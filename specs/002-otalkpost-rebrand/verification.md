# 002. OtalkPost 리브랜딩 검증

- 브랜치: `002-otalkpost-rebrand`, 분기 커밋 `8b2dbb7b`
- 실행 환경: Docker 개발 컨테이너(`trypost-app-1`, Alpine, PHP 8.5.12), PostgreSQL 16 테스트 DB
- 실행 방식: Superpowers `executing-plans`(순차, 이 세션). 실행 기록은 `.superpowers/sdd/tasks/progress.md`(로컬, Git 무시)

## 격리

worktree를 쓰지 않고 작업 브랜치에서 구현했다. 개발 컨테이너가 이 저장소 디렉터리를 마운트하므로 worktree마다 컨테이너를 따로 띄워야 하기 때문이다(research R7).

## 실행 환경의 제약

- **Pest TIA:** `tests/Pest.php`의 `pest()->tia()->locally()`가 로컬 실행에서 git을 요구하는데, 컨테이너에 git이 없다. `--no-tia`를 쓰면 순차 실행은 되지만 병렬 워커는 이 옵션을 받지 못한다. 그래서 테스트를 `--no-tia`로 순차 실행한다. 개발 환경을 바꾸지 않기 위해 git을 설치하지 않았다(constitution 원칙 III).
- **메모리:** 순차 실행은 개발용 PHP 메모리 한도(512MB)를 넘으므로 `php -d memory_limit=-1`로 실행한다.
- **브라우저 테스트:** 컨테이너가 Alpine(musl)이라 Playwright 브라우저를 설치할 수 없다. 브라우저 테스트는 로컬에서 실행하지 못하며, push 뒤 GitHub Actions의 결과로 확인한다.

## 기준선(T002)

대상: `8b2dbb7b`과 같은 코드. 작업 트리에는 문서, `tests/Unit/BrandLeftoversTest.php`(새 테스트), 임시 이미지만 추가돼 있었다.

| 검사 | 명령 | 종료 코드 | 결과 |
|---|---|---|---|
| Pint | `vendor/bin/pint --test` | 0 | 2,938개 파일 통과 |
| Prettier | `npm run format:check` | 1 | 430개 파일에서 형식 차이. 원래부터 있는 상태다(CI는 `npm run format`만 실행하고 검사하지 않는다) |
| ESLint | `npm run lint -- --no-fix` | 0 | 통과 |
| 빌드 | `npm run build` | 0 | 통과 |
| 백엔드 테스트 | `php -d memory_limit=-1 vendor/bin/pest --no-tia --compact --exclude-testsuite=Browser` | 1 | 21 failed, 1 todo, 12,780 passed(950초). 19건은 새 `BrandLeftoversTest`(아래 T003 RED). 기존 실패 2건은 아래 표 |
| 브라우저 테스트 | `./vendor/bin/pest tests/Browser …` | 실행 못 함 | 위 "실행 환경의 제약" 참조 |

### 기준선의 기존 실패

이 두 건은 리브랜딩과 무관하며, 리브랜딩 뒤에도 같은 상태면 새 실패로 세지 않는다.

| 테스트 | 증상 | 추정 원인 |
|---|---|---|
| `Tests\Feature\App\BillingControllerTest` > an amount discount is formatted… | 기대값 `US$ 18,00`, 실제 `$18.00` | 컨테이너의 ICU 로캘 데이터가 CI와 다르다 |
| `Tests\Feature\App\Repurpose\TranslationKeysTest` > every en… | `Call to undefined method Illuminate\Container\Container::basePath()` | 순차 실행에서 앞선 테스트가 전역 컨테이너를 바꿔 놓는다(테스트 순서 의존) |

## T003: 남은 흔적 테스트 RED

기준선 실행에서 `tests/Unit/BrandLeftoversTest.php`의 19건이 모두 실패했다: 로캘 17개(`locale translations never show the upstream brand`), 이메일 템플릿 1건, MCP 문자열 1건.
실패 원인은 아직 바꾸지 않은 TryPost 문구이며, 테스트 자체의 오류(문법, 경로)가 아니다.

## 스토리별 실행 결과

| 태스크 | 확인 | 결과 |
|---|---|---|
| T007~T009(US1 번역) | `SingleLineCopyTest`, `LocalizationParityTest` | 6개 로캘 8개 문구가 길이 예산을 넘어 그 로캘에서 줄였다(예산은 올리지 않음). 83건 통과 |
| T015(US1) | `DeleteAccountCopyTest`, 문구·키 테스트, `BrandLeftoversTest`, `tests/Feature/App/Auth` | 284건 통과. 이메일·MCP 2건은 해당 스토리에서 해결 |
| T016~T020(US2) | `cd maizzle && npm run build`, `tests/Feature/App/Mail` | 14개 템플릿을 다시 빌드했고 diff는 머리말·꼬리말에만 있다. 89건 통과. 원래 템플릿으로 되돌리면 13건 실패(기대값이 변경을 잡는다) |
| T021(US3 RED) | `McpServerIdentityTest`, `ChatGptSignInTest` | 경로(`mcp/trypost`)와 서버 이름(`TryPost`) 때문에 3건 실패 |
| T023~T027(US3 GREEN) | `tests/Feature/App/Mcp`, `WellKnownTest`, `McpPromptTest`, `LoadWorkspaceFromTokenTest`, `BrandLeftoversTest` | 669건 통과, 1 todo |
| T028~T035(US4) | `InsightsExportTest`, `tests/Feature/App/Auth`, `BrandLeftoversTest` | 178건 통과 |
| T036(US5) | `BrandLeftoversTest` | 19건 통과. `lang/ko/settings.php`에 TryPost를 넣자 `settings.preferences.theme.description`을 짚으며 실패했고, 되돌린 뒤 통과(SC-006) |
| T037(US5) | 변경 소식 관련 테스트 9개 파일, `php artisan changelog:sync` | 108건 통과. 동기화 결과 0 생성, 8 삭제 |

## 전체 품질 게이트(T040~T041)

| 검사 | 명령 | 종료 코드 | 결과 |
|---|---|---|---|
| Pint | `vendor/bin/pint --dirty --format agent` | 0 | passed |
| ESLint | 바꾼 `resources/js` 파일에 `npx eslint` | 0 | 통과 |
| Prettier | 실행하지 않음 | – | 컨테이너의 Prettier가 원본 형식과 달라 관계없는 줄 400개를 다시 썼다. 원본과의 차이를 키우지 않기 위해 쓰지 않았다 |
| 빌드 | `npm run build` | 0 | 통과 |
| Wayfinder | `php artisan wayfinder:generate` | 0 | MCP 헬퍼가 `/mcp/otalkpost`로 바뀌었다(생성 파일, Git 무시) |
| 백엔드 전체 | `php -d memory_limit=-1 vendor/bin/pest --no-tia --compact --exclude-testsuite=Browser` | 1 | 2 failed, 1 todo, 12,801 passed(951초). 실패 2건은 기준선의 기존 실패와 같다. **새 실패 0건** |
| 리뷰 반영분 | `McpServerIdentityTest`, `SingleLineCopyTest`, `McpPromptTest`, `BrandLeftoversTest`, `ChatGptSignInTest` | 0 | 88건 통과. `PostPlatformMetaRules`에 TryPost를 넣자 `tools/list` 검사가 실패했고, 되돌린 뒤 통과 |
| 워크플로 구성 | `node .specify/scripts/check-workflow-wiring.mjs` | 0 | `Workflow wiring OK … (fork)` |
| 브라우저 테스트 | – | 실행 못 함 | 기대값만 고쳤다(로그인 제목, 언어 전환, 사이드바 로고, 미디어 권한 안내, 게시 기록 공유, AI 초대 카드, MCP 설정, 도움말 메뉴, 문서 링크, 지원 메일, 공유 이미지 파일 이름). push 뒤 GitHub Actions에서 확인해야 한다 |

## 화면 확인(quickstart 5절)

- 로그인 화면(`http://localhost:8000/login`): 임시 마크와 "Log in to OtalkPost"가 보인다. 리뷰 영역은 결정대로 원문이다.
- 탭 제목은 `TryPost`로 보인다. 로컬 `.env`의 `APP_NAME="TryPost"` 때문이며, 코드 기본값과 `.env.example`은 OtalkPost다. 사용자 환경 파일이라 바꾸지 않았다.
- 가입 화면은 이 개발 환경에서 404다. 리브랜딩 전부터 있는 설정 문제로 보이며 이번 범위 밖이다.
- 로그인이 필요한 화면(사이드바, 도움말 메뉴, 채널 연결 안내, AI 연결)과 Mailpit 메일은 개발 DB에 계정을 만들지 않기 위해 직접 보지 않았다. 해당 동작은 기능 테스트와 브라우저 테스트 기대값으로 다룬다.

## 코드 리뷰(T043)

- 방식: 새 서브에이전트(opus)의 독립 리뷰. 판정 "수정 후 병합 가능", Critical 0, Important 4, Minor 8.
- Important 4건을 모두 반영했다: 공유 이미지 파일 이름 브라우저 테스트, AI 초대 카드의 두 번째 버튼("Other apps"), `tools/list` 전체 검사, `APP_NAME` 접두사 위험 문서화.
- 미뤄 둔 Minor: 쓰이지 않는 vendor 메일 머리말의 alt, Unsplash `utm_source`(운영 준비 목록에 기록), 프랑스어 아포스트로피 혼용, 채널 연결 안내 서명이 스크린 리더에 이름을 두 번 읽는 문제, 저장소 주소 중복, `resources/js`의 하드코딩 주소 검사 부재.

## 성공 기준

| 기준 | 결과 | 근거 |
|---|---|---|
| SC-001 | 통과 | `BrandLeftoversTest` 로캘 17건 통과(고객 리뷰 문구 제외) |
| SC-002 | 통과 | `BrandLeftoversTest` 이메일·MCP 문자열 통과, `McpServerIdentityTest`의 `initialize`·`tools/list` 검사 통과 |
| SC-003 | 통과(코드 기준) | `app`, `config`, `routes`, `resources/js`, `resources/views`, `maizzle/components`에 `trypost.it`·`trypostit` 링크 없음(리뷰 확인). 이메일은 `MailRenderingTest`가 확인. 예외: 고객 리뷰 영역의 G2 링크(FR-014) |
| SC-004 | 통과 | `SingleLineCopyTest` 통과(예산 변경 없음, 새 버튼 이름 예산 등록) |
| SC-005 | 백엔드 통과, 브라우저 미확인 | 백엔드 새 실패 0건. 브라우저 테스트는 CI에서 확인해야 한다 |
| SC-006 | 통과 | 일부러 넣은 TryPost를 번역·MCP 두 경로 모두에서 잡았다 |
| SC-007 | 부분 확인 | 식별자 보존을 diff로 확인했다(삭제·변경된 보호 식별자 0, 키에 `trypost`가 든 번역 키 34개 유지). 리브랜딩 전 데이터로 앱을 직접 열어 보는 확인은 개발 DB에 그런 데이터가 없어 하지 못했다 |
