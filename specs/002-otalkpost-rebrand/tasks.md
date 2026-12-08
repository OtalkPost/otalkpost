---

description: "OtalkPost 리브랜딩 태스크 목록"
---

# Tasks: OtalkPost 리브랜딩

**Input**: `specs/002-otalkpost-rebrand/`의 설계 산출물

**Prerequisites**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/external-surfaces.md](contracts/external-surfaces.md), [quickstart.md](quickstart.md)

**Tests**: 사용자가 실패 기준선 측정과 남은 흔적 테스트의 실패 확인을 먼저 하라고 요청했다. 동작이 바뀌는 곳(남은 흔적 검사, MCP 주소와 서버 이름, ChatGPT 숨김)은 테스트를 먼저 쓰고 실패를 확인한다.
번역과 정적 문구만 바꾸는 태스크는 기존 테스트의 기대값을 고치고 관련 테스트를 실행한다.

**Organization**: 사용자 스토리(spec.md의 US1~US5)별로 단계를 나눈다.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: 다른 파일을 고치고 미완료 태스크에 의존하지 않아 병렬로 할 수 있다
- **[Story]**: 해당 사용자 스토리(US1~US5)
- 명령은 저장소 루트에서 실행한다. 개발 호스트에 PHP와 `node_modules`가 없으므로 PHP·npm 명령 앞에 `docker compose exec app`을 붙인다

## Path Conventions

Laravel + Inertia 단일 저장소다. 서버 코드는 `app/`, `config/`, `routes/`, 프론트엔드는 `resources/js/`, 번역은 `lang/`, 이메일 원본은 `maizzle/`, 테스트는 `tests/`에 있다.

---

## Phase 1: Setup

**Purpose**: 실행 환경을 띄우고 리브랜딩 전 실패 기준선을 잰다

- [x] T001 개발 컨테이너를 띄우고(`docker compose up -d`) 마이그레이션과 프론트엔드 빌드가 되는지 확인한다(`docker compose exec app php artisan migrate --force`, `docker compose exec app npm run build`). 격리 방식(worktree 대신 작업 브랜치, research R7)을 `specs/002-otalkpost-rebrand/verification.md`에 기록한다
- [x] T002 리브랜딩 전 기준선을 잰다. 대상 커밋은 `8b2dbb7b`(작업 트리 변경 없음)이다. `vendor/bin/pint --test`, `npm run format:check`, `npm run lint`, `./vendor/bin/pest --compact --parallel`, `./vendor/bin/pest tests/Browser --compact --parallel --processes=3`를 실행하고, 실패 목록을 `specs/002-otalkpost-rebrand/verification.md`의 기준선 절에 기록한다. 브라우저 테스트를 실행할 수 없으면 이유를 기록한다

---

## Phase 2: Foundational

**Purpose**: 모든 스토리가 쓰는 검사, 임시 마크, 동기화 보호 설정을 먼저 만든다

**⚠️ CRITICAL**: 이 단계를 마치기 전에는 스토리 작업을 시작하지 않는다

- [x] T003 `testing-best-practices` 스킬을 읽고 `tests/Unit/BrandLeftoversTest.php`를 쓴다. 검사 범위와 예외는 research R2를 따른다: `lang/*/*.php` 값(`auth.reviews.*` 제외), `maizzle/components/*.html`, `maizzle/templates/*.html`, `app/Mcp/**/*.php`의 문자열 리터럴. 실패 메시지에 파일과 키(또는 줄)를 적는다. 실행해서 **실패하는 것을 확인하고**(RED) 결과를 `verification.md`에 남긴다
- [x] T004 임시 마크 SVG를 정한다(research R3: 원형 바탕 `#3660E0`, 흰색 "O"). 개발 컨테이너의 ImageMagick과 임시 디렉터리에 받은 Roboto Slab Bold로 `public/favicon.svg`, `public/favicon.ico`, `public/apple-touch-icon.png`(180×180), `public/images/trypost/icon.png`(512×512), `public/images/trypost/logo-light.png`, `public/images/trypost/logo-dark.png`(948×208), `public/images/emails/logo-header.png`(664×148)를 만든다. 서체 파일은 저장소에 넣지 않는다
- [x] T005 [P] 원본 동기화 보호 설정을 갱신한다. `.specify/workflow.env`의 `UPSTREAM_PROTECTED_PATHS`에 `maizzle/`, `routes/ai\.php`, `config/`, `app/Mcp/`, `resources/changelog/`, `README\.md`, `public/`를 더하고, `spec-docs/workflow.md`의 "수정한 원본 소유 파일" 표에 이 기능이 고치는 원본 파일 묶음(번역 파일, Maizzle 머리말·꼬리말, 설정 기본값, MCP 경로·서버·도구 설명, 이미지, README)을 기록한다. `node .specify/scripts/check-workflow-wiring.mjs`로 확인한다
- [x] T006 [P] 원본 동기화 스킬의 2-5절(커밋 직후 검증) `lang/` 행에 `tests/Unit/BrandLeftoversTest.php`를 더한다. `.claude/skills/speckit-sync/SKILL.md`, `.agents/skills/speckit-sync/SKILL.md`, `.cursor/skills/speckit-sync/SKILL.md` 세 사본을 똑같이 고치고 구성 검사로 사본이 같은지 확인한다

**Checkpoint**: 남은 흔적 테스트가 실패 상태로 준비되고, 임시 이미지와 동기화 보호가 갖춰졌다

---

## Phase 3: User Story 1 - 고객이 앱에서 OtalkPost 브랜드만 본다 (Priority: P1) 🎯 MVP

**Goal**: 16개 언어의 앱 화면, 로고, 탭 제목과 아이콘, 공유 이미지에서 서비스 이름이 OtalkPost다(FR-001~FR-003)

**Independent Test**: quickstart 2절의 문구 테스트와 5절의 화면 확인(로그인, 사이드바, 채널 연결 안내, 공유 이미지)

### Implementation for User Story 1

- [x] T007 [US1] `lang/<16개 로캘>/*.php`의 값에서 `TryPost.it`를 먼저, 그다음 `TryPost`를 `OtalkPost`로 바꾼다(data-model.md `브랜드 표기.서비스 이름`). 키는 바꾸지 않고 `lang/*/auth.php`의 `reviews` 블록은 그대로 둔다(FR-014). 바꾼 뒤 `git diff --stat lang/`과 남은 `TryPost` 위치를 확인한다
- [x] T008 [US1] `in-app-copy` 스킬을 읽고, `lang/<16개 로캘>/channels.php`의 `details.signature`를 로캘마다 "OtalkPost 팀"에 해당하는 자연스러운 문구로 다시 쓴다
- [x] T009 [US1] `php artisan test --compact tests/Feature/App/SingleLineCopyTest.php tests/Feature/App/LocalizationParityTest.php`를 실행한다. 길이 예산을 넘는 로캘 문구는 그 로캘에서 줄이고, 줄일 수 없을 때만 슬롯이 맞는지 확인한 뒤 `tests/fixtures/single-line-copy.php`의 예산을 올린다
- [x] T010 [P] [US1] `inertia-vue-development` 스킬을 읽고 `resources/js/components/app/AppLogo.vue`의 마크를 T004의 임시 마크로, 글자 로고 `trypost.it`를 `OtalkPost`로, `aria-label`을 `OtalkPost`로 바꾼다
- [x] T011 [P] [US1] `resources/js/lib/app/shareCard/frame.ts`의 `paintLogo`가 임시 마크를 그리게 하고, `resources/js/lib/app/streakShareImage.ts`의 글자 `TryPost`를 `OtalkPost`로, 파일 이름 접두사를 `otalkpost-streak-`로 바꾼다(data-model.md `브랜드 표기.내려받는 파일 접두사`). 파일 위 주석의 TryPost도 맞춘다
- [x] T012 [P] [US1] `resources/js/components/app/channels/ConnectChannelDetails.vue`의 창업자 사진(`/images/reviews/paulo-castellano.jpg`)을 임시 마크로 바꾼다
- [x] T013 [P] [US1] `resources/js/components/app/analytics/workspace/TopPosts.vue`의 출처 표시, `resources/js/app.ts`의 앱 이름 기본값, `resources/views/app.blade.php`의 `config('app.name', …)` 기본값을 `OtalkPost`로 바꾼다
- [x] T014 [P] [US1] 영어 전용 관리자 화면의 설명 문구를 바꾼다: `resources/js/pages/admin/Index.vue`, `resources/js/pages/admin/posts/Index.vue`, `resources/js/pages/admin/users/Insights.vue`, `resources/js/components/admin/users/profile/UserIntegrationsTab.vue`
- [x] T015 [US1] US1이 바꾼 문구·로고를 기대하는 기존 테스트를 찾아(`grep -rn "TryPost\|trypost.it" tests/`) 기대값을 고치고 해당 테스트 파일을 실행한다. 원본 동작을 확인하는 테스트(예: `PublicationOrigin::TryPost`)는 고치지 않는다

**Checkpoint**: 앱 화면이 16개 언어에서 OtalkPost를 보여 주고 관련 테스트가 통과한다

---

## Phase 4: User Story 2 - 고객이 받는 이메일이 OtalkPost에서 온다 (Priority: P2)

**Goal**: 이메일의 보낸 사람, 머리말, 본문, 꼬리말, 링크가 OtalkPost다(FR-004, FR-005)

**Independent Test**: quickstart 2절의 이메일 테스트와 5절의 Mailpit 확인

### Implementation for User Story 2

- [x] T016 [P] [US2] `maizzle/components/header.html`의 로고 링크를 `https://otalkpost.com`, alt를 `OtalkPost`로 바꾼다(data-model.md `브랜드 표기.홈페이지`)
- [x] T017 [P] [US2] `maizzle/components/footer.html`에서 슬로건의 브랜드 링크와 이름을 OtalkPost로, GitHub 링크를 `https://github.com/OtalkPost/otalkpost`로 바꾸고, X·YouTube·Discord·Instagram 아이콘 링크를 빼고, 저작권 표시를 `OtalkPost`로 바꾼다(contracts/external-surfaces.md 이메일 표)
- [x] T018 [P] [US2] `config/mail.php`의 발신 주소 기본값을 `no-reply@otalkpost.com`, 발신자 이름 기본값을 `OtalkPost`로 바꾼다(data-model.md `브랜드 표기.발신 주소`, `브랜드 표기.발신자 이름`)
- [x] T019 [US2] `cd maizzle && npm run build`로 `resources/views/mail/*.blade.php`를 다시 만든다. Blade를 직접 고치지 않는다
- [x] T020 [US2] `php artisan test --compact tests/Feature/App/Mail`을 실행하고, TryPost 문구나 링크를 기대하는 이메일 테스트의 기대값을 고친다

**Checkpoint**: 모든 이메일이 OtalkPost 브랜드로 렌더링되고 이메일 테스트가 통과한다

---

## Phase 5: User Story 3 - 고객이 AI 앱을 OtalkPost에 연결한다 (Priority: P3)

**Goal**: MCP 주소가 `/mcp/otalkpost`이고, AI 앱에 보이는 이름과 설명이 OtalkPost이며, ChatGPT 연결이 보이지 않는다(FR-008, FR-009)

**Independent Test**: quickstart 3절과 5절의 AI 연결 화면 확인

### Tests for User Story 3

> 먼저 쓰고 실패를 확인한다

- [x] T021 [US3] `mcp-development` 스킬을 읽고, MCP 주소가 `/mcp/otalkpost`로 끝나고 `initialize` 응답의 서버 이름이 `OtalkPost`인지 확인하는 기능 테스트를 `tests/Feature/App/Mcp/`의 알맞은 파일에 더한다. 실행해서 실패를 확인한다(RED)
- [x] T022 [US3] AI 연결 목록과 초대 카드에 ChatGPT가 없는지 확인하는 기대를 `tests/Browser/App/McpSettingsTest.php`와 `tests/Browser/App/Tours/McpPromptTourTest.php`에 더하고, ChatGPT 버튼을 누르는 기존 시나리오를 정리한다. 실행해서 실패를 확인한다(RED)

### Implementation for User Story 3

- [x] T023 [US3] `routes/ai.php`의 MCP 경로를 `/mcp/otalkpost`로 바꾼다. 라우트 이름 `mcp.trypost`는 그대로 둔다(data-model.md `브랜드 표기.MCP 주소 경로`). `path => 'mcp/trypost'`를 쓰는 `tests/Feature/App/Mcp/ChatGptSignInTest.php`, `tests/Feature/App/Mcp/OAuthRegistrationTest.php`, `tests/Feature/App/WellKnownTest.php`와 주소 문자열을 기대하는 다른 테스트를 고친다
- [x] T024 [US3] `app/Mcp/Servers/TryPostServer.php`의 `#[Name]`을 `OtalkPost`로, `#[Instructions]`의 TryPost를 OtalkPost로 바꾼다. 클래스명과 아이콘 경로는 그대로 둔다
- [x] T025 [US3] AI 앱에 보이는 문자열의 TryPost를 OtalkPost로 바꾼다: `app/Mcp/Tools/**`의 설명, `app/Support/PostPlatformMetaRules.php`의 메타 설명, `app/Http/Middleware/Mcp/ChallengeChatGptToolCalls.php`의 로그인 안내. 도구 이름과 동작은 바꾸지 않는다
- [x] T026 [US3] `resources/js/lib/mcpClients.ts`에서 ChatGPT 항목과 `CHATGPT_APP_URL`을 빼고, `resources/js/components/app/tours/McpPromptTour.vue`의 ChatGPT 버튼을 뺀다. 초대 카드의 앱 아바타 목록(`AVATAR_APPS`)에서 ChatGPT를 뺄지 판단해 기록한다. 서버의 ChatGPT 처리(`McpClient::ChatGpt`, `ChatGptMcpClient`)는 그대로 둔다(research R5)
- [x] T027 [US3] `php artisan test --compact tests/Feature/App/Mcp tests/Feature/App/WellKnownTest.php tests/Feature/App/McpPromptTest.php tests/Feature/App/Api/LoadWorkspaceFromTokenTest.php`와 T022의 브라우저 테스트를 실행해 통과를 확인한다(GREEN)

**Checkpoint**: AI 연결 주소와 이름이 OtalkPost이고 ChatGPT 진입점이 없다

---

## Phase 6: User Story 4 - 도움과 문서, 지원이 OtalkPost로 이어진다 (Priority: P4)

**Goal**: 문서, 지원, 소스, 버전 링크와 외부 요청 식별, 내려받는 파일 이름이 OtalkPost다(FR-006, FR-007, FR-010~FR-012)

**Independent Test**: quickstart 5절의 도움말 메뉴와 차단 화면 확인, 계약 표의 링크 대조

### Implementation for User Story 4

- [x] T028 [P] [US4] `resources/js/lib/app/docs.ts`의 `DOCS_URL`을 `https://docs.otalkpost.com`으로 바꾼다(data-model.md `브랜드 표기.문서`)
- [x] T029 [US4] `resources/js/components/app/WorkspaceMenuContent.vue`에서 문서 링크가 `DOCS_URL`을 쓰게 하고, Discord 링크와 상태 페이지 배지를 빼고, GitHub 항목을 `https://github.com/OtalkPost/otalkpost`로 바꾼다(data-model.md `브랜드 표기.소스 저장소`). 쓰지 않게 된 코드(상태 배지 테마 계산 등)를 정리한다
- [x] T030 [P] [US4] `resources/js/components/settings/BuildVersion.vue`의 `REPOSITORY_URL`을 `https://github.com/OtalkPost/otalkpost`로 바꾼다
- [x] T031 [P] [US4] `resources/js/pages/app/auth/Blocked.vue`의 지원 메일을 `team@okr.best`로 바꾼다(data-model.md `브랜드 표기.지원 메일`)
- [x] T032 [P] [US4] 서버 기본값을 바꾼다: `config/app.php`의 `url`과 `webhook_url` → `https://app.otalkpost.com`, `config/trypost.php`의 약관·개인정보처리방침 기본값과 `user_agent` 기본값, `app/Services/Http/SafeHttpFetcher.php`의 `USER_AGENT`(data-model.md `브랜드 표기.앱`, `브랜드 표기.약관`, `브랜드 표기.개인정보처리방침`, `브랜드 표기.User-Agent`)
- [x] T033 [P] [US4] `app/Http/Controllers/App/InsightsController.php`와 `app/Http/Controllers/App/ChannelController.php`의 CSV 파일 이름 접두사를 `otalkpost-insights-`로 바꾼다(data-model.md `브랜드 표기.내려받는 파일 접두사`)
- [x] T034 [P] [US4] `.env.example`과 `docker/.env.docker.example`의 `APP_NAME`, `APP_URL`, 발신 주소, User-Agent 예시를 data-model.md의 값과 맞춘다
- [x] T035 [US4] US4가 바꾼 값(문서 주소, 도움말 메뉴, 버전 링크, User-Agent, CSV 파일 이름)을 기대하는 기존 테스트를 고치고 실행한다. 도움말 메뉴의 링크 구성이 바뀌었으므로 관련 브라우저 테스트도 실행한다

**Checkpoint**: 앱에서 나가는 링크가 모두 계약 표와 같다

---

## Phase 7: User Story 5 - 운영자가 원본 변경을 받아도 브랜드가 유지된다 (Priority: P5)

**Goal**: 남은 흔적 테스트가 통과하고, 원본 소식과 원본 소개가 정리되며, 기존 데이터가 그대로 동작한다(FR-013, FR-015~FR-017)

**Independent Test**: quickstart 1절(검사 통과와 일부러 넣은 TryPost의 실패), 6절(기존 데이터)

### Implementation for User Story 5

- [x] T036 [US5] `php artisan test --compact tests/Unit/BrandLeftoversTest.php`가 통과하는지 확인한다(GREEN). 실패하면 남은 위치를 고친다. 아무 번역 값에 `TryPost`를 넣어 실패하는지 확인한 뒤 되돌리고, 두 결과를 `verification.md`에 남긴다(SC-006)
- [x] T037 [P] [US5] `resources/changelog/`의 원본 항목 8개 폴더를 지우고 `.gitkeep`을 남긴다(research R6). `php artisan test --compact tests/Feature/App/Commands/SyncChangelogTest.php`와 What's New 관련 테스트를 실행하고, 항목이 없을 때 화면이 오류 없이 열리는지 확인한다
- [x] T038 [P] [US5] `README.md`를 OtalkPost 소개로 다시 쓴다. TryPost를 기반으로 한 AGPL-3.0 소프트웨어라는 사실과 원본 저장소(`https://github.com/trypostit/trypost`)를 밝히고, `LICENSE.md`와 원저작권 고지는 그대로 둔다(FR-017)
- [x] T039 [US5] 기존 데이터 호환을 확인한다(SC-007). 바꾸지 않을 식별자(data-model.md "바꾸지 않는 식별자" 표)가 diff에 없는지 확인하고, quickstart 6절대로 리브랜딩 전 데이터를 연다

**Checkpoint**: 모든 사용자 스토리가 완료되고 남은 흔적 테스트가 통과한다

---

## Phase 8: Polish & Cross-Cutting Concerns

- [x] T040 `vendor/bin/pint --dirty --format agent`, `npm run format`, `npm run lint`, `npm run build`, `php artisan wayfinder:generate`(라우트 변경 확인)를 실행한다
- [x] T041 전체 테스트를 실행하고 T002의 기준선과 비교한다: `./vendor/bin/pest --compact --parallel`, `./vendor/bin/pest tests/Browser --compact --parallel --processes=3`. 새 실패가 0개인지 `verification.md`에 기록한다(SC-005)
- [x] T042 quickstart.md 1~6절을 실제로 실행하고 SC-001~SC-007별 결과를 `verification.md`에 기록한다
- [x] T043 `requesting-code-review`로 독립 리뷰를 받는다. spec(FR·SC), 계약 표, diff, 테스트 결과를 넘기고, `receiving-code-review`로 Critical·Important 문제를 해결한다
- [x] T044 `speckit-converge`로 명세와 구현을 비교하고 남은 일을 이 파일에 더해 처리한다
- [ ] T045 `finishing-a-development-branch`로 마무리한다. 커밋과 `main` 반영(`--ff-only`)은 사용자 확인을 받은 뒤 한다(AGENTS.md Git 규칙). 공개 출시 전 할 일(고객 리뷰 교체, 운영 준비 목록)을 사용자에게 다시 알린다

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup(Phase 1)**: 바로 시작한다. T002는 T001 뒤에 실행한다
- **Foundational(Phase 2)**: Setup 뒤에 한다. T003(RED)은 모든 스토리보다 먼저다. T004의 이미지는 US1(T010~T012)과 US2(이메일 머리말)에 쓰인다
- **User Stories(Phase 3~7)**: Foundational 뒤에 우선순위 순서(P1 → P5)로 순차 실행한다. US5의 T036은 US1~US4가 끝나야 통과한다
- **Polish(Phase 8)**: 모든 스토리 뒤에 한다

### User Story Dependencies

- **US1(P1)**: Foundational 뒤에 시작한다. 다른 스토리에 의존하지 않는다
- **US2(P2)**: Foundational 뒤에 시작한다. `lang/*/mail.php`는 T007에서 바뀌므로 T020은 T007 뒤에 실행한다
- **US3(P3)**: Foundational 뒤에 시작한다. `lang/*/mcp.php`는 T007에서 바뀐다
- **US4(P4)**: Foundational 뒤에 시작한다. 독립적이다
- **US5(P5)**: US1~US4가 끝난 뒤에 T036을 실행한다. T037, T038은 독립적이다

### Within Each User Story

- 테스트를 먼저 쓰고 실패를 확인한 뒤 구현한다(T003, T021, T022)
- 번역 값을 바꾼 뒤 길이 테스트를 돌린다(T007 → T009)
- Maizzle 원본을 고친 뒤 빌드한다(T016~T018 → T019)

### Parallel Opportunities

- T005와 T006은 서로 다른 파일이라 병렬로 할 수 있다
- US1의 T010~T014는 서로 다른 Vue·TS 파일이라 병렬로 할 수 있다
- US4의 T028, T030~T034는 서로 다른 파일이다
- 이 계획은 `executing-plans`로 순차 실행한다(plan.md 프로젝트 검토). [P] 표시는 나중에 서브에이전트로 나눌 때 참고한다

---

## Parallel Example: User Story 1

```text
Task: "T010 AppLogo.vue의 마크와 글자 로고"
Task: "T011 shareCard/frame.ts와 streakShareImage.ts"
Task: "T012 ConnectChannelDetails.vue의 사진"
Task: "T013 TopPosts.vue, app.ts, app.blade.php"
Task: "T014 관리자 화면 설명 문구"
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Phase 1과 2를 마친다(기준선, 실패하는 남은 흔적 테스트, 임시 이미지)
2. Phase 3(US1)을 마친다
3. **멈추고 확인한다**: 앱 화면을 16개 언어로 보고 문구 테스트를 실행한다

### Incremental Delivery

1. US1 → 화면 확인
2. US2 → 이메일 확인
3. US3 → AI 연결 확인
4. US4 → 링크 확인
5. US5 → 남은 흔적 테스트 통과, 마무리

---

## Notes

- 내부 식별자(data-model.md "바꾸지 않는 식별자")는 어떤 태스크에서도 바꾸지 않는다
- 이메일 Blade, Wayfinder 생성 파일은 생성 명령으로만 바꾼다
- 커밋은 사용자 확인을 받은 뒤 스토리 단위로 나눈다

## 검증 과제 (삭제하지 않는다)

- 실행 입력: 태스크 ID, 선행 의존, 변경 파일, 완료 조건과 검증 명령을 적는다. Superpowers 실행 스킬은 이 tasks.md를 정본으로 사용한다.
- 작업 격리: 구현 코드 수정 전에 worktree를 준비·확인하고 같은 기능의 spec·plan·tasks가 있는지 확인한다. 이 기능은 research R7에 따라 작업 브랜치에서 구현하고 그 사실을 기록한다.
- 코드 리뷰: 명세 준수·코드 품질을 검토하고 Critical·Important 문제를 해결한다. 독립 리뷰를 못 하면 그 한계를 기록한다.
- 품질 게이트: 변경 범위에 맞는 검사와 운영 문서(spec-docs/workflow.md)의 품질 게이트를 실행하고, 기준선 대비 새 실패가 0개인지 기록한다.
- 종단 검증: quickstart.md를 실제로 실행하고 결과를 verification.md에 기록한다.
- SC 검증: spec.md의 SC-###마다 측정·확인 결과를 남긴다.
- 동작 테스트에는 구현 전 실패와 구현 후 통과를 연결한다. 문서·번역만 바꾸면 해당 없음과 이유를 기록한다.
- 브랜치 마무리: 최신 검증과 converge 뒤에 진행한다. 남은 과제가 있으면 구현·리뷰·검증으로 돌아간다.
- 원본 관련 변경이면 원본 SHA와 cherry-pick·adapt·exclude·spec·건너뜀·기준선 판정을 남긴다. 이 기능은 원본 반영이 아니므로 해당 없음이다.

## Phase 9: Convergence

- [ ] T046 push 뒤 GitHub Actions의 브라우저 테스트(`tests/Browser`) 결과를 확인하고, 이 기능이 바꾼 기대값(로그인 제목, 언어 전환, 사이드바 로고, 미디어 권한 안내, 게시 기록 공유, AI 초대 카드, MCP 설정, 도움말 메뉴, 문서 링크, 지원 메일, 공유 이미지 파일 이름)에서 실패가 나오면 고친다 per SC-005 (partial)
