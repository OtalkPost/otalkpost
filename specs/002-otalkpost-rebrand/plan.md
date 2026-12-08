# Implementation Plan: OtalkPost 리브랜딩

**Branch**: `002-otalkpost-rebrand` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/002-otalkpost-rebrand/spec.md`

## Summary

고객에게 보이는 브랜드를 TryPost에서 OtalkPost로 바꾼다. 16개 로캘의 번역 값, Maizzle 이메일, Vue 화면, 임시 마크와 이미지, MCP 서버 이름과 주소,
설정 기본값을 고친다. 저장된 데이터와 외부 연동이 의존하는 내부 식별자는 그대로 둔다.
원본 동기화로 TryPost 문구가 다시 들어오면 실패하는 테스트를 둔다. 결정 근거는 [설계 문서](../../spec-docs/otalkpost-rebrand-design.md)와 [research.md](research.md)에 있다.

## Technical Context

**Language/Version**: PHP 8.5(Laravel 13), TypeScript(Vue 3, Inertia v3)

**Primary Dependencies**: laravel/mcp, laravel-vue-i18n, Maizzle(이메일 빌드), ImageMagick(개발 컨테이너, 이미지 생성)

**Storage**: 변경 없음(DB 구조와 저장 값은 바꾸지 않는다)

**Testing**: Pest(단위·기능·브라우저), PostgreSQL 테스트 DB. 개발 Docker 컨테이너에서 실행한다

**Target Platform**: Linux 서버(Docker), 웹 브라우저

**Project Type**: 웹 애플리케이션(Laravel + Inertia SPA)

**Performance Goals**: 해당 없음(문구와 정적 파일 변경)

**Constraints**: 원본 소유 파일 변경 최소화(원칙 VIII), 16개 로캘 동시 변경, 단일 줄 문구 길이 예산, 이메일 Blade는 Maizzle 빌드로만 생성, 내부 식별자 유지

**Scale/Scope**: 번역 값 약 1,100곳(16개 로캘, 약 220개 파일), Maizzle 머리말·꼬리말, Vue·TS 파일 약 15개, PHP 설정·MCP 파일 약 20개, 이미지 7개, 테스트 기대값 갱신

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| 원칙 | 판정 | 근거 |
|---|---|---|
| I. 작업 브랜치와 선형 반영 | 통과 | `002-otalkpost-rebrand`에서 작업하고 `main`에 `--ff-only`로 반영한다 |
| II. 기존 아키텍처와 규칙 | 통과 | AGENTS.md의 이메일(Maizzle + `__()`), 아이콘, 문구 길이, 브라우저 테스트 규칙을 따른다. 생성 파일(이메일 Blade, Wayfinder)은 생성 명령으로만 바꾼다. LICENSE와 원저작권 고지는 유지한다 |
| III. 도구와 검사 통일 | 통과 | Composer·npm, 개발 컨테이너에서 CI와 같은 품질 게이트를 실행한다. 구현 전에 실패 기준선을 측정한다 |
| IV. 결과를 증거로 설명 | 통과 | quickstart와 SC별 결과를 `verification.md`에 남긴다 |
| V. spec-kit과 Superpowers 역할 분리 | 통과 | 설계는 brainstorming, 명세·계획·태스크는 spec-kit, 구현은 `executing-plans` + TDD로 실행한다 |
| VI. 경로와 메모리 이식 금지 | 통과 | 문서에는 저장소 상대 경로만 쓴다 |
| VII. 한국어로 짧게 | 통과 | 산출물을 한국어로 쓴다 |
| VIII. 원본 소유 파일 최소 변경 | 통과(정당화 있음) | 고객에게 보이는 값만 바꾸고 식별자는 유지한다. 번역 파일 약 220개를 고치는 것은 사용자가 고른 접근 A의 결과이며, 아래 Complexity Tracking에 기록한다 |

설계 후 재확인: Phase 1 산출물(데이터 모델, 계약, quickstart)이 위 판정을 바꾸지 않는다.

## Project Structure

### Documentation (this feature)

```text
specs/002-otalkpost-rebrand/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/external-surfaces.md
├── checklists/requirements.md
└── tasks.md             # speckit-tasks에서 만든다
spec-docs/
├── otalkpost-rebrand-design.md
└── otalkpost-launch-checklist.md
```

### Source Code (repository root)

```text
lang/<16 locales>/*.php                         # 번역 값(키는 유지, auth.reviews 제외)
maizzle/components/{header,footer}.html          # 이메일 머리말·꼬리말
resources/views/mail/*.blade.php                 # Maizzle 빌드 결과(직접 수정 금지)
resources/views/app.blade.php                    # 탭 제목 기본값
resources/js/
├── app.ts                                       # 앱 이름 기본값
├── components/app/AppLogo.vue                   # 임시 마크와 글자 로고
├── components/app/WorkspaceMenuContent.vue      # 도움말 메뉴 링크
├── components/app/channels/ConnectChannelDetails.vue
├── components/app/analytics/workspace/TopPosts.vue
├── components/app/tours/McpPromptTour.vue       # ChatGPT 버튼 숨김
├── components/settings/BuildVersion.vue         # 버전 링크 저장소
├── lib/mcpClients.ts                            # ChatGPT 항목 제거
├── lib/app/docs.ts                              # DOCS_URL
├── lib/app/shareCard/frame.ts, lib/app/streakShareImage.ts
├── pages/app/auth/Blocked.vue                   # 지원 메일
└── pages/admin/**, components/admin/users/profile/UserIntegrationsTab.vue
app/
├── Mcp/Servers/TryPostServer.php                # 서버 이름·설명(클래스명 유지)
├── Mcp/Tools/**                                 # 도구 설명 문자열
├── Http/Middleware/Mcp/ChallengeChatGptToolCalls.php 등   # AI에 보이는 안내
├── Support/PostPlatformMetaRules.php            # AI에 넘기는 메타 설명
├── Services/Http/SafeHttpFetcher.php            # User-Agent
└── Http/Controllers/**/{InsightsController,ChannelController}.php   # CSV 파일 이름
config/{app,mail,trypost}.php                    # 기본값
routes/ai.php                                    # MCP 경로
public/{favicon.svg,favicon.ico,apple-touch-icon.png}
public/images/{trypost/icon.png,trypost/logo-light.png,trypost/logo-dark.png,emails/logo-header.png}
resources/changelog/                             # 원본 항목 삭제, .gitkeep 유지
.env.example, docker/.env.docker.example, README.md
tests/Unit/BrandLeftoversTest.php                # 새 테스트
tests/**                                         # TryPost 문구·MCP 경로를 기대하는 테스트 갱신
```

**Structure Decision**: 기존 Laravel + Inertia 구조를 그대로 쓴다. 새 파일은 테스트 하나뿐이고, 나머지는 기존 파일의 값과 정적 자산을 바꾼다.

## Complexity Tracking

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| 원본 소유 번역 파일 약 220개 수정(원칙 VIII) | 고객에게 보이는 이름을 16개 언어에서 바꿔야 한다(FR-001) | 읽을 때 치환(B)은 파일과 화면이 달라 문구 관리가 어렵고 누락 위험이 있다. 사용자가 A를 골랐다 |
| 원본 소유 파일 `routes/ai.php` 한 줄 수정 | 고객이 붙여 넣는 MCP 주소에 TryPost가 보이지 않아야 한다(FR-008, 사용자 결정) | 경로 유지는 고객이 매번 다른 회사 이름을 보게 한다 |

## 프로젝트 검토

- **시작 브랜치와 기준 커밋:** `002-otalkpost-rebrand`, `main`의 `8b2dbb7b`에서 분기했다.
- **관련 지침과 필요한 스킬:** AGENTS.md의 "Emails (Maizzle + i18n)", "Translated copy must fit its UI slot", "Icons", "Browser Tests", "Writing in-app copy" 절, `.ai/rules/index.md`의 경로별 규칙.
  스킬은 `in-app-copy`(문구 재작성), `testing-best-practices`(새 테스트), `inertia-vue-development`(Vue 변경), `mcp-development`(MCP 서버·도구)를 로드한다.
- **영역별 변경을 나눌 방법:** 사용자 스토리별로 나눈다. ① 남은 흔적 테스트(먼저 실패 확인) ② 번역 파일 ③ 앱 화면과 이미지 ④ 이메일 ⑤ MCP·AI 연결 ⑥ 링크·설정·문서 ⑦ What's New. 커밋도 이 단위로 나눈다.
- **worktree 준비:** 개발 Docker 컨테이너가 이 디렉터리를 마운트하므로 worktree를 만들지 않고 작업 브랜치에서 구현한다. 격리를 하지 않은 사실과 이유를 `verification.md`에 남긴다(research R7).
- **Superpowers 실행 방식:** `executing-plans`로 `tasks.md`를 순서대로 실행한다. 번역 파일 치환처럼 기계적인 작업과 테스트 기대값 갱신이 서로 의존하므로 순차 실행이 맞다. 동작이 바뀌는 곳(남은 흔적 테스트, ChatGPT 숨김, MCP 경로)은 TDD로 실패를 먼저 확인한다.
- **리뷰 방법:** 구현 뒤 `requesting-code-review`로 서브에이전트 독립 리뷰를 받는다. 명세(FR·SC)와 계약 표, 변경 diff, 테스트 결과를 함께 넘긴다.
- **원본 충돌 가능성:** 번역 파일, Maizzle 꼬리말, `routes/ai.php`, `config/*.php`, MCP 도구 설명이 원본과 달라진다. 원본이 TryPost가 든 줄을 고치면 동기화 때 충돌이 난다.
  새로 고치는 원본 파일 가운데 주요 파일을 운영 문서의 "수정한 원본 소유 파일" 표에 기록하고, `UPSTREAM_PROTECTED_PATHS`에 `maizzle/`, `routes/ai.php`, `config/`, `app/Mcp/`, `resources/changelog/`, `README.md`를 더한다. 원본 동기화 스킬의 반영 직후 검사에 남은 흔적 테스트를 넣는다.
- **기준선·품질 게이트·종단 검증:** 구현 전에 컨테이너에서 [quickstart](quickstart.md) 4절 명령을 실행해 실패 목록을 기준선으로 기록한다. 구현 뒤 quickstart 1~6절을 실행한다.
- **다른 체크아웃에서 재현:** `docker compose up -d` 뒤 quickstart를 따른다. 서체 파일은 임시 디렉터리에 받아 쓰고 저장소에 넣지 않으므로, 이미지를 다시 만들 때는 [research R3](research.md)의 절차를 따른다.
