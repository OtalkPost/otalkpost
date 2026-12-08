# OtalkPost 리브랜딩 설계

- 상태: 승인 대기(2026-12-08). 사용자 결정과 검토자 지적을 반영했다
- 브랜치: `002-otalkpost-rebrand`
- 관련 문서: [운영 준비 목록](otalkpost-launch-checklist.md)

## 1. 의도

TryPost를 포크한 이 저장소를 **한국 고객 대상 SaaS "OtalkPost"**로 직접 운영한다. 고객이 앱, 이메일, AI 앱 연결 화면,
공유 이미지에서 보는 브랜드는 모두 OtalkPost여야 한다. 다른 회사(TryPost)의 이름, 연락처, 커뮤니티, 고객 리뷰가 남으면 안 된다.
동시에 원본(trypostit/trypost)의 변경을 계속 받아 와야 하므로, 원본과의 차이는 필요한 만큼만 만든다(constitution 원칙 VIII).

## 2. 목표, 비목표, 반목표

**목표**

- 고객에게 보이는 모든 텍스트·이미지·링크에서 TryPost를 OtalkPost로 바꾸거나 제거한다.
- OtalkPost의 주소(홈페이지, 앱, 문서 사이트, 지원 메일, 저장소)를 코드 기본값과 링크에 반영한다.
- AGPL에 따라 이용자가 소스 저장소를 찾을 수 있게 한다.
- 원본이 TryPost가 들어간 새 문구를 가져오면 테스트가 알려 준다.

**비목표**(별도 작업으로 진행한다)

- 로그인하지 않은 방문자의 기본 언어를 한국어로 바꾸는 일
- 원화 가격과 결제 설정
- SNS 개발자 앱 등록과 심사(준비 내용은 [운영 준비 목록](otalkpost-launch-checklist.md)에 정리한다)
- 최종 로고 디자인(파일이 준비되면 교체한다)

**반목표**(동작해도 실패로 본다)

- TryPost 고객의 실명 리뷰나 원본 창업자의 서명이 OtalkPost 것처럼 보인다.
- 링크가 TryPost의 문서, Discord, 상태 페이지, 지원 메일로 이어진다.
- 저장된 데이터나 외부 연동이 깨진다. 내부 식별자(클래스명, `config('trypost.*')`, enum 값 `trypost`, Stripe 메타데이터 키,
  브라우저 저장소 키 `trypost:<id>`, 세션 쿠키 기본값, 환경 변수 이름 `TRYPOST_*`, 번역 키 `by_trypost` 등)를 바꾸면 이렇게 된다.
- 원본 동기화가 사실상 불가능해질 만큼 원본 파일을 넓게 고친다.

## 3. 제약

- 표기는 `OtalkPost`(대문자 O와 P)다. 도메인과 URL은 소문자 `otalkpost`다.
- 주소: 홈페이지 `https://otalkpost.com`, 앱 `https://app.otalkpost.com`, 문서 `https://docs.otalkpost.com`,
  지원 메일 `team@okr.best`, 저장소 `https://github.com/OtalkPost/otalkpost`(공개).
- 16개 로캘을 함께 고친다. 단일 줄 문구의 길이 예산(`tests/fixtures/single-line-copy.php`)을 넘으면 그 로캘의 문구를 줄인다.
  OtalkPost는 TryPost보다 2자 길다.
- 이메일은 Maizzle 템플릿과 `lang/*/mail.php`만 고치고 `cd maizzle && npm run build`로 Blade를 다시 만든다.
- 한국어 조사: 두 이름 모두 '포스트'(모음)로 끝나게 읽히므로 기존 한국어 문장의 조사를 그대로 쓸 수 있다.
- 개발 호스트에 PHP가 없으므로 PHP 명령과 테스트는 Docker 개발 컨테이너에서 실행한다.

## 4. 접근

| 방법 | 내용 | 장단점 |
|---|---|---|
| **A. 번역 파일을 직접 고친다(선택)** | 16개 로캘 번역 파일의 TryPost를 OtalkPost로 바꾸고, 남은 흔적을 잡는 테스트를 둔다 | 파일과 화면이 같아서 고치기 쉽고, 길이 테스트가 실제 문구를 잰다. 원본이 같은 줄을 고치면 동기화 때 충돌이 나고, 원본의 새 문구는 동기화 때 손봐야 한다 |
| B. 읽을 때 치환한다 | 번역 파일은 원본대로 두고 서버 번역 로더와 브라우저 번역 로딩에서 바꿔 끼운다 | 동기화 충돌이 적다. 파일과 화면이 달라 헷갈리고, 치환에서 빠진 경로로 TryPost가 노출될 수 있으며, 새로 써야 하는 문구는 결국 따로 덮어써야 한다 |
| C. 번역 문구를 `:app` 자리표시자로 바꾼다 | 모든 문구와 호출부에 앱 이름을 넘긴다 | 바꿀 줄과 호출부가 가장 많고 동기화 충돌도 가장 많아서 제외했다 |

사용자가 A를 골랐다. OtalkPost는 한국어 문구를 직접 다듬어 갈 서비스이므로, 보이는 대로 고칠 수 있는 구조가 오래 간다.

## 5. 바꿀 것

### 5-1. 번역 파일(16개 로캘)

- 값에 들어 있는 `TryPost`, `TryPost.it`를 `OtalkPost`로 바꾼다. 키(`by_trypost`, `published_via_trypost` 등)는 바꾸지 않는다.
- 이름만 바꾸면 사실과 달라지는 문구는 새로 쓴다.
  - 원본 창업자 서명(`channels.php`의 `details.signature`, "Paulo from TryPost.it") → 로캘마다 "OtalkPost 팀"에 해당하는 문구.
  - ChatGPT 연결 단계 문구(`mcp.connect…chatgpt.*`)는 ChatGPT 연결을 숨기므로(5-2) 화면에 나오지 않는다. 그래도 이름은 바꿔 둔다.
- **G2 리뷰 문구는 고치지 않는다**(`auth.php`의 `reviews` 블록). 실제 사람이 TryPost에 대해 쓴 문장이므로, 이름을 바꾸면 그 사람이 OtalkPost를 추천한 것처럼 보인다(5-3).
- 이메일 꼬리말의 슬로건(`mail.layout.tagline`)은 `:brand` 자리에 OtalkPost가 들어가므로 문구는 그대로 쓴다.

### 5-2. 앱 화면(Vue, TypeScript)

| 위치 | 변경 |
|---|---|
| `components/app/AppLogo.vue` | 글자 로고 `trypost.it` → `OtalkPost`, aria-label → `OtalkPost`, 마크는 임시 마크(5-4)로 교체 |
| `lib/app/shareCard/frame.ts`(`paintLogo`), `lib/app/streakShareImage.ts` | 공유 이미지의 마크와 글자 → 임시 마크와 `OtalkPost`, 파일 이름 접두사 `trypost-streak-` → `otalkpost-streak-` |
| `lib/app/docs.ts` | `DOCS_URL` → `https://docs.otalkpost.com`. 하위 경로는 그대로 둔다 |
| `components/app/WorkspaceMenuContent.vue` | 문서 링크는 `DOCS_URL`을 쓴다. Discord 링크와 상태 페이지 배지를 뺀다. 이미 있는 GitHub 항목(`github.com/trypostit`)을 `https://github.com/OtalkPost/otalkpost`로 바꾼다. 이 항목이 AGPL 소스 안내를 맡으므로 새 번역 키는 만들지 않는다 |
| `components/settings/BuildVersion.vue` | 버전 링크의 저장소 `github.com/trypostit/trypost` → `github.com/OtalkPost/otalkpost`. 포크의 커밋 해시는 원본 저장소에 없기 때문이다 |
| `lib/mcpClients.ts`, `components/app/tours/McpPromptTour.vue`, MCP 연결 단계 | **ChatGPT 연결을 숨긴다**(사용자 결정). ChatGPT 목록 항목과 AI 초대 카드의 ChatGPT 버튼을 빼고, TryPost의 ChatGPT 앱 주소(`CHATGPT_APP_URL`)를 쓰지 않는다. 초대 카드의 앱 아바타 목록에서도 ChatGPT를 뺄지는 구현에서 판단한다. OtalkPost ChatGPT 앱을 등록하면 다시 켠다 |
| `components/app/channels/ConnectChannelDetails.vue` | TryPost 창업자 사진(`/images/reviews/paulo-castellano.jpg`) → 임시 마크, 서명 → "OtalkPost 팀"(사용자 결정) |
| `pages/app/auth/Blocked.vue` | `support@trypost.it` → `team@okr.best` |
| `components/app/analytics/workspace/TopPosts.vue` | 출처 표시 `TryPost` → `OtalkPost` |
| `app.ts`, `resources/views/app.blade.php` | 앱 이름 기본값 `TryPost.it` → `OtalkPost` |
| 관리자 화면(영어 전용) `pages/admin/Index.vue`, `posts/Index.vue`, `users/Insights.vue`, `components/admin/users/profile/UserIntegrationsTab.vue` | 설명 문구의 TryPost → OtalkPost |

### 5-3. 고객 리뷰는 개발 기간에 그대로 둔다

로그인·가입 화면(`layouts/AuthSplitLayout.vue`)과 Welcome 플랜 단계(`pages/app/welcome/Plan.vue`)에 TryPost의 G2 리뷰 5건이 실명·사진과 함께 나온다.
**사용자 결정:** 개발 기간에는 지금 모습 그대로 두고 화면을 눈으로 확인한다. 베타 사용자의 리뷰를 받으면 교체한다.
리뷰 문구, `lib/app/reviews.ts`, G2 링크, 사진 파일은 이번 작업에서 고치지 않는다.
이 영역은 반목표("TryPost 고객 리뷰가 OtalkPost 것처럼 보인다")에 해당하므로, [운영 준비 목록](otalkpost-launch-checklist.md)에 공개 출시 전 교체 항목으로 올렸다.

### 5-4. 이미지

새 로고가 없으므로 단순한 임시 마크를 만든다. 원형 바탕에 흰색 "O" 하나를 넣는다. 색은 앱의 기본 강조색을 쓰고, 밝은 테마와 어두운 테마에서 모두 보여야 한다.
이 SVG 하나에서 아래 파일을 만든다. 파일 이름은 원본과 같게 둔다.

- `public/favicon.svg`, `public/favicon.ico`, `public/apple-touch-icon.png`(180×180)
- `public/images/trypost/icon.png`(512×512), `logo-light.png`, `logo-dark.png`(약 948×208, 마크와 `OtalkPost` 글자)
- `public/images/emails/logo-header.png`(664×148)

### 5-5. 이메일(Maizzle)

- `maizzle/components/header.html`: 로고 링크 → `https://otalkpost.com`, alt → `OtalkPost`.
- `maizzle/components/footer.html`: 슬로건의 브랜드 링크 → `https://otalkpost.com`, 표시 이름 → `OtalkPost`.
  GitHub 링크 → OtalkPost 저장소. X, YouTube, Discord, Instagram 아이콘은 뺀다. 저작권 표시 → `© <연도> OtalkPost`.
- 빌드 뒤 `resources/views/mail/*.blade.php`가 다시 만들어진다.

### 5-6. 서버 설정과 기본값

| 위치 | 변경 |
|---|---|
| `config/app.php` | `url`, `webhook_url` 기본값 → `https://app.otalkpost.com` |
| `config/mail.php` | 발신 주소 기본값 → `no-reply@otalkpost.com` |
| `config/trypost.php` | 약관·개인정보처리방침 기본값 → `https://otalkpost.com/terms`, `/privacy`. User-Agent 기본값 → `OtalkPost/1.0 (+https://otalkpost.com)` |
| `app/Mcp/Servers/TryPostServer.php` | `#[Name('OtalkPost')]`, 설명 문구의 TryPost → OtalkPost. 클래스명과 아이콘 경로는 그대로 둔다 |
| `app/Services/Http/SafeHttpFetcher.php` | 링크 미리보기 등 외부 요청의 User-Agent `TryPostBot/1.0 (+https://trypost.it)` → `OtalkPostBot/1.0 (+https://otalkpost.com)` |
| `config/mail.php` 발신자 이름 | 기본값 `'TryPost'` → `'OtalkPost'` |
| `routes/ai.php` | MCP 주소 `/mcp/trypost` → `/mcp/otalkpost`(사용자 결정). 라우트 이름 `mcp.trypost`는 내부 식별자로 둔다. OAuth 보호 리소스 메타데이터와 관련 테스트의 경로도 맞춘다 |
| `app/Http/Middleware/Mcp/ChallengeChatGptToolCalls.php` 등 | AI 앱에 보이는 안내 "Sign in to TryPost to continue." → OtalkPost |
| `app/Mcp/Tools/**`, `app/Support/PostPlatformMetaRules.php` | AI 앱에 넘기는 도구 설명과 메타 설명의 TryPost → OtalkPost. 문장만 바꾸고 도구 이름과 동작은 그대로 둔다 |
| 인사이트 내보내기(`InsightsController`, `ChannelController`) | CSV 파일 이름 `trypost-insights-*` → `otalkpost-insights-*` |
| `.env.example`, `docker/.env.docker.example` | `APP_NAME`, `APP_URL` 등 위의 값과 맞춘다 |

### 5-7. 저장소 문서

- `README.md`를 OtalkPost 소개로 바꾼다. TryPost를 기반으로 한 AGPL-3.0 소프트웨어라는 사실과 원본 저장소 링크를 남긴다.
- `LICENSE.md`와 `composer.json`의 원저자 표기는 그대로 둔다.
- `AGENTS.md`, `.ai/rules`, `releases/`, 테스트 안의 TryPost는 개발 기록과 내부 식별자이므로 바꾸지 않는다.

### 5-8. 제가 정한 사항(검토 필요)

1. **고객과 AI가 보는 서버 문구도 범위에 넣는다:** 번역 파일과 이메일 밖에 있는 ChatGPT 안내, MCP 도구 설명, CSV 파일 이름, 메일 발신자 이름, 버전 링크(5-2, 5-6).
2. **도움말 메뉴의 소스 안내:** 새 항목을 만들지 않고 기존 GitHub 항목의 주소를 바꾼다.
3. **What's New(변경 소식):** `resources/changelog`의 원본 항목 8건은 TryPost 릴리스 소식이고 커버 이미지에 TryPost 로고가 있다.
   항목을 모두 지우고 폴더만 남긴다. 기능은 켜 둔 채 OtalkPost 소식을 쓸 때 다시 채운다. 원본이 새 항목을 추가하면 동기화 때 제외한다.
4. **템플릿 작성자 표시**(`create.templates.by_trypost`): 기본 템플릿은 OtalkPost가 제공하는 것이므로 "By OtalkPost"로 바꾼다.
5. **"다른 TryPost 사용자와 비교"** 순위: OtalkPost 사용자끼리 비교하는 것이므로 이름만 바꾼다.

## 6. 남은 흔적을 막는 테스트

`tests/Unit`에 테스트 하나를 둔다. 아래 파일에 `TryPost`나 `trypost.it`가 값으로 남아 있으면 실패한다.

- `lang/*/*.php`의 번역 값. 키는 제외하고, `auth.php`의 `reviews` 블록은 리뷰를 교체할 때까지 예외로 둔다
- `maizzle/components/*.html`, `maizzle/templates/*.html`
- `app/Mcp/**`의 PHP 파일. 클래스명 `TryPostServer`처럼 코드 식별자는 제외하고 AI에 보이는 문자열만 본다

원본 동기화에서 TryPost가 들어간 새 문구를 받으면 이 테스트가 실패하므로, `speckit-sync`의 반영 직후 검사에서 바로 알 수 있다.

## 7. 검증

- 위 6의 테스트, `SingleLineCopyTest`, `LocalizationParityTest`, `MailRenderingTest`, `OfferCopyTest`
- 바꾼 화면과 기능의 기존 테스트(로고, 도움말 메뉴, 채널 연결 안내, AI 초대 카드와 MCP 설정, MCP 주소를 쓰는 테스트, 공유 이미지, MCP 서버 정보, 인사이트 내보내기)
- `npm run lint`, `npm run format:check`, `npm run build`, `vendor/bin/pint --dirty`
- 실패 기준선: 첫 기능이므로 작업 전 커밋에서 위 테스트를 먼저 실행해 기록한다.
- 브라우저에서 로그인, 가입, 사이드바 로고, 도움말 메뉴, 채널 연결 안내, AI 연결 화면, 이메일 미리보기를 직접 확인한다.

## 8. 사용자 결정 기록

| 질문 | 결정 |
|---|---|
| 번역 문구를 바꾸는 방법 | A. 번역 파일을 직접 고친다 |
| ChatGPT 연결 | OtalkPost ChatGPT 앱을 등록하기 전까지 숨긴다 |
| MCP 주소 | `/mcp/otalkpost`로 바꾼다 |
| 로그인·가입 화면과 Welcome 플랜 단계의 리뷰 | 개발 기간에는 그대로 두고, 베타 사용자 리뷰로 교체한다 |
| 채널 연결 안내의 사진과 서명 | 임시 마크와 "OtalkPost 팀" |
| 준비되지 않은 링크(Discord, 상태 페이지, SNS) | 링크를 뺀다 |
| 문서 사이트, 지원 메일 | `https://docs.otalkpost.com`, `team@okr.best` |

## 9. 구현하는 사람에게 남긴 것

- 임시 마크의 정확한 색과 SVG, PNG를 만드는 도구(개발 컨테이너의 도구나 브라우저 렌더링 등)
- 테스트가 TryPost 문자열을 직접 확인하는 곳의 기대값 갱신
- 16개 로캘에서 길이 예산을 넘는 문구의 축약 표현
