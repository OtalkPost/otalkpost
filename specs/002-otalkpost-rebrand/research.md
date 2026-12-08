# 002. OtalkPost 리브랜딩 조사

## R1. 번역 문구를 바꾸는 방법

- **Decision**: 16개 로캘의 `lang/<locale>/*.php` 값에서 `TryPost.it`, `TryPost`를 `OtalkPost`로 직접 바꾼다(설계 문서 접근 A, 사용자 결정). 키는 바꾸지 않는다.
- **Rationale**: 파일에 보이는 글자가 화면과 같아서 문구를 찾고 다듬기 쉽고, `SingleLineCopyTest`가 실제 문구의 길이를 잰다.
- **Alternatives considered**: 읽을 때 치환(B), `:app` 자리표시자(C). 설계 문서 4절에서 제외했다.
- **주의**: `TryPost.it`를 먼저 바꾼 뒤 `TryPost`를 바꾼다. 순서가 반대면 `OtalkPost.it`가 남는다. `auth.php`의 `reviews` 블록은 바꾸지 않는다(FR-014).
  사람이 다시 써야 하는 문구는 `channels.details.signature` 하나다.

## R2. 남은 흔적을 잡는 테스트의 형태

- **Decision**: Pest 단위 테스트 하나(`tests/Unit/BrandLeftoversTest.php`)에서 세 범위를 검사한다.
  1. `lang/*/*.php`를 `require`로 읽어 `Arr::dot()`으로 펼친 값. `auth.reviews.*`는 제외한다.
  2. `maizzle/components/*.html`, `maizzle/templates/*.html`의 텍스트.
  3. `app/Mcp/**/*.php`의 문자열 리터럴. PHP 토크나이저(`PhpToken::tokenize`)로 `T_CONSTANT_ENCAPSED_STRING`만 보므로, 클래스명 `TryPostServer`나 `use` 문은 걸리지 않는다.
  검사어는 대소문자를 무시한 `trypost`이고, 실패 메시지에 파일과 키(또는 줄)를 적는다.
- **Rationale**: 원본 동기화로 TryPost 문구가 다시 들어오면 `speckit-sync`의 반영 직후 검사에서 바로 실패한다(SC-006). 코드 식별자를 제외해야 원본과 같은 클래스명을 유지할 수 있다.
- **Alternatives considered**: 저장소 전체 grep 테스트. 내부 식별자와 개발 문서까지 걸려서 예외 목록이 커지므로 제외했다.

## R3. 임시 마크와 이미지 파일

- **Decision**: 원형 바탕에 흰색 "O"를 넣은 SVG를 한 번 정의한다. 앱 로고(`AppLogo.vue`)와 공유 이미지(`shareCard/frame.ts`의 `paintLogo`)는 같은 모양을 코드로 그린다.
  PNG와 ICO는 개발 컨테이너의 ImageMagick으로 만든다. 글자가 들어가는 로고(README용 `logo-*.png`, 이메일 머리말)는 앱의 로고 서체인 Roboto Slab Bold(OFL)를 임시 디렉터리에 받아서 쓰고, 서체 파일은 저장소에 넣지 않는다.
- **Rationale**: 개발 컨테이너에 ImageMagick이 설치되어 있고(`docker/Dockerfile`), 호스트에는 이미지 도구가 없다. 저장소에는 서체 파일이 없다.
- **Alternatives considered**: 브라우저로 렌더링해 캡처하는 방법. Playwright 설치가 추가로 필요해서 제외했다.
- **색**: 마크 바탕은 앱의 기본 강조색 계열의 남색 `#3660E0`(기존 마크의 파란 조각과 같은 색)으로 하고, "O"는 흰색이다. 밝은 테마와 어두운 테마에서 모두 보인다.

## R4. MCP 주소 변경의 영향

- **Decision**: `routes/ai.php`의 경로만 `/mcp/otalkpost`로 바꾸고 라우트 이름 `mcp.trypost`는 그대로 둔다.
- **Rationale**: 앱 코드(`McpSettingsController`, `HandleInertiaRequests`)는 `route('mcp.trypost')`로 주소를 만들므로 자동으로 따라간다. OAuth 메타데이터 라우트(`mcp.oauth.protected-resource.nested` 등)는 `path` 인자로 경로를 받는다.
- **함께 고칠 테스트**: `path => 'mcp/trypost'`를 직접 쓰는 `ChatGptSignInTest`, `OAuthRegistrationTest`, `WellKnownTest`.

## R5. ChatGPT 연결 숨기기

- **Decision**: 프론트엔드의 클라이언트 목록(`lib/mcpClients.ts`)에서 ChatGPT 항목과 `CHATGPT_APP_URL`을 빼고, AI 초대 카드(`McpPromptTour.vue`)의 ChatGPT 버튼을 뺀다.
  서버의 `App\Enums\AccessToken\McpClient::ChatGpt`, ChatGPT 로그인 처리(`ChatGptMcpClient`, `ChallengeChatGptToolCalls`)는 그대로 둔다.
- **Rationale**: 서버 쪽은 ChatGPT가 연결을 시도할 때의 동작이라 숨길 대상이 아니고, 나중에 OtalkPost ChatGPT 앱을 등록하면 다시 쓴다. 고객에게 보이는 진입점만 막는다.
- **확인할 것**: 초대 카드의 클릭 기록(`app.mcp.prompt.store`, `client`)에 ChatGPT 값이 들어오지 않게 되는지, 그리고 이 변경이 `tests/Browser/App/Tours/McpPromptTourTest.php`와 `McpPromptTest`에 어떤 영향을 주는지 확인한다.

## R6. What's New 항목 삭제

- **Decision**: `resources/changelog`의 8개 항목 폴더를 지우고 `.gitkeep`만 남긴다.
- **Rationale**: `changelog:sync`는 폴더 자체가 없을 때만 실패하고, 항목이 없으면 기존 행을 지운다. `SyncChangelogTest`의 "shipped entries are valid" 테스트는 빈 폴더에서도 통과한다.
  `ChangelogEntryModelTest`는 가짜 경로를 쓰므로 영향이 없다.
- **확인할 것**: 항목이 없을 때 사이드바 카드와 What's New 화면이 오류 없이 빈 상태를 보여 주는지 확인한다.

## R7. 실행 환경

- **Decision**: 테스트와 PHP 명령은 Docker 개발 컨테이너(`docker compose up -d`)에서 실행한다. 프론트엔드 빌드와 lint도 컨테이너의 `node_modules`로 실행한다.
- **Rationale**: 호스트에는 PHP와 `node_modules`가 없다.
- **격리**: 개발 컨테이너가 이 저장소 디렉터리를 마운트하므로, worktree를 따로 만들면 컨테이너도 따로 띄워야 한다. 그래서 worktree 대신 작업 브랜치 `002-otalkpost-rebrand`에서 구현하고, 격리를 하지 않은 사실과 이유를 `verification.md`에 남긴다.
