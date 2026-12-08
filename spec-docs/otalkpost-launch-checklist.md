# OtalkPost 운영 준비 목록

OtalkPost를 한국 고객 대상 SaaS로 운영하려면 코드 밖에서 준비해야 할 것이 있다. 이 문서는 그 목록이다.
항목마다 앱의 어느 곳이 그 항목을 쓰는지, 준비되기 전까지 앱이 어떻게 동작하는지 적었다.

정해진 값은 다음과 같다(2026-12-08).

| 항목 | 값 |
|---|---|
| 표기 | OtalkPost |
| 홈페이지 | https://otalkpost.com |
| 앱 | https://app.otalkpost.com |
| 문서 사이트 | https://docs.otalkpost.com |
| 지원 메일 | team@okr.best |
| 소스 저장소 | https://github.com/OtalkPost/otalkpost (공개) |

## 1. 꼭 준비해야 하는 것

### 1-1. 로고와 아이콘

지금은 TryPost의 로고 파일이 들어 있다. 새 파일이 준비될 때까지 앱은 "OtalkPost" 글자 로고와 단순한 임시 마크를 쓴다.

| 파일 | 크기·형식 | 쓰이는 곳 |
|---|---|---|
| 앱 마크 | 정사각형 SVG. 밝은 배경과 어두운 배경에서 모두 보여야 한다 | 사이드바와 로그인 화면의 로고(`AppLogo.vue`, 인라인 SVG) |
| `public/favicon.svg`, `public/favicon.ico` | SVG, ICO(32×32 포함) | 브라우저 탭 |
| `public/apple-touch-icon.png` | 180×180 PNG | iOS 홈 화면 |
| `public/images/trypost/icon.png` | 512×512 PNG | AI 앱(Claude, ChatGPT)에 보이는 MCP 서버 아이콘 |
| `public/images/trypost/logo-light.png`, `logo-dark.png` | 약 948×208 PNG, 밝은 배경용과 어두운 배경용 | README와 저장소 소개 |
| `public/images/emails/logo-header.png` | 664×148 PNG(표시 크기 150×33의 약 4배) | 모든 이메일의 머리말 |

파일 이름은 원본과 같게 유지한다. 그래야 원본 동기화 때 충돌이 적다.

### 1-2. 도메인과 메일 발송

- `otalkpost.com`, `app.otalkpost.com`, `docs.otalkpost.com`의 DNS를 연결한다.
- **발신 주소(제안):** `no-reply@otalkpost.com`을 기본값으로 둔다. 발송 서비스에 도메인을 등록하고 SPF, DKIM, DMARC 레코드를 설정한다. 다른 주소를 쓰려면 알려 준다.
- 고객이 답장할 곳은 지원 메일 `team@okr.best`다.

### 1-3. 문서 사이트(docs.otalkpost.com)

앱은 아래 경로로 문서를 연다. 사이트가 열리기 전에는 이 링크가 열리지 않으므로, 최소한 첫 화면과 아래 경로를 먼저 만든다.

| 경로 | 앱에서 여는 곳 |
|---|---|
| `/` | 도움말 메뉴, 채널 연결 화면, 게시 목표 설정 |
| `/ai/introduction` | 설정 > MCP(AI 앱 연결) |
| `/knowledge-base/media#<네트워크>` | 미디어 제한 안내. 앵커: `instagram`, `facebook`, `threads`, `x-twitter`, `linkedin`, `tiktok`, `youtube`, `pinterest`, `bluesky`, `mastodon`, `discord`, `telegram`, `google-business-profile` |
| `/platforms/<네트워크>` | 채널 연결 안내. 슬러그: `instagram`, `facebook`, `threads`, `x-twitter`, `linkedin`, `tiktok`, `youtube`, `pinterest`, `bluesky`, `mastodon`, `discord`, `telegram` |

경로를 바꾸려면 `resources/js/lib/app/docs.ts`도 함께 고쳐야 한다.

### 1-4. 약관과 개인정보처리방침

- 이용약관 `https://otalkpost.com/terms`, 개인정보처리방침 `https://otalkpost.com/privacy`를 만든다. 가입 화면과 SNS 개발자 앱 심사가 이 주소를 요구한다.
- 유료 서비스를 운영하면 개인정보보호법에 따른 개인정보처리방침 공개, 전자상거래법에 따른 사업자 정보 표시와 통신판매업 신고가 필요할 수 있다. 법률 자문을 받아 확정한다.

### 1-5. SNS 개발자 앱 심사

TryPost 이름으로 등록한 앱은 쓸 수 없다. 네트워크마다 OtalkPost 이름으로 개발자 앱을 새로 만들고 심사를 받는다.
자세한 요건은 [3절 외부 앱 심사](#3-외부-앱-심사)에 정리했다.

### 1-6. 결제(Stripe)

Stripe 계정에 OtalkPost 상품과 가격을 만들고 `STRIPE_*` 환경 변수에 넣는다. 오퍼는 관리자 화면에서 다시 만든다.
원화 가격은 이번 리브랜딩 범위가 아니며 별도 작업으로 진행한다.

### 1-7. 공개 출시 전에 교체할 것

- **로그인·가입 화면과 Welcome 플랜 단계의 고객 리뷰:** 지금은 TryPost 사용자가 TryPost에 대해 쓴 G2 리뷰(실명, 사진)가 원문 그대로 나온다. 개발 기간에는 그대로 두고, 베타 사용자의 리뷰를 받으면 교체한다. 교체하기 전에는 공개 출시하지 않는다.

## 2. 있으면 좋은 것

아래 항목은 준비되기 전까지 앱과 이메일에서 링크를 뺀다. TryPost의 채널로 연결되지 않게 하기 위해서다.
준비되면 알려 주면 링크를 다시 넣는다.

| 항목 | 지금 링크가 있는 곳 |
|---|---|
| 커뮤니티(예: Discord, 카카오톡 오픈채팅) | 도움말 메뉴, 이메일 꼬리말(지금은 뺐다). TryPost의 기능 요청 게시판 링크도 뺐다 |
| 서비스 상태 페이지 | 도움말 메뉴의 상태 배지(지금은 뺐다) |
| SNS 계정(X, YouTube, Instagram 등) | 이메일 꼬리말 |
| 채팅 상담(Crisp) | 도움말 메뉴의 "채팅" 항목. Crisp 위젯이 페이지에 있을 때만 열린다. 저장소에는 위젯 설정이 없으므로 GTM 등으로 OtalkPost의 Crisp 계정을 넣거나, 쓰지 않을 경우 이 항목을 숨긴다 |

## 3. 외부 앱 심사

2026-12-08에 각 플랫폼의 공식 문서로 확인한 내용이다. 문서에 없는 내용은 "공식 문서에 없음"으로 적었다.
요건과 가격은 바뀔 수 있으므로 신청할 때 링크를 다시 확인한다.

### 3-1. 먼저 시작할 순서

1. **Google 비즈니스 프로필:** 신청자의 비즈니스 프로필이 인증된 뒤 **60일 넘게** 운영 중이어야 API 접근을 신청할 수 있다. OtalkPost 회사 프로필을 지금 만들고 인증한다.
2. **Meta 비즈니스 인증 → 앱 심사**(Facebook, Instagram 두 종류, Threads): 권한마다 최근 30일 안에 성공한 API 호출이 있어야 하므로, 연동이 동작한 뒤에 제출한다.
3. **LinkedIn Community Management API:** 법인 확인과 페이지 관리자 확인이 필요하고, 거절되면 앱을 새로 만들어 다시 신청해야 한다.
4. **TikTok:** 앱 심사(며칠~2주) 뒤 Direct Post 감사를 따로 받는다. 통과 전에는 게시물이 비공개로만 올라간다.
5. **Google OAuth 인증과 YouTube 할당량 감사:** 브랜드 인증 2~3영업일, 민감 범위 약 10영업일. 그 뒤 할당량 감사를 신청한다.
6. **Pinterest:** Trial 심사 뒤 Standard 승격.
7. **빠르거나 심사가 없는 것:** Canva, Unsplash, Giphy, Discord(100개 서버 이상부터), X(심사 없음, 선불 크레딧 필요), Telegram, Mastodon, Bluesky.

### 3-2. 모든 심사에 공통으로 필요한 것

- `https://otalkpost.com`에 실제 서비스 소개 페이지. 로그인 화면만 있는 홈페이지는 TikTok 심사에서 거절된다.
- 홈페이지에서 보이는 곳에 이용약관과 개인정보처리방침 링크
- 1024×1024 앱 아이콘(Meta, TikTok). 플랫폼의 상표를 넣지 않는다.
- 심사자용 테스트 계정과 접속 안내
- 권한별 시연 영상. Meta는 영어 화면, 1080p 이상, 소리 없이 자막으로 만든다.
- 사업자 정보: 법인명, 주소, 사업용 이메일(개인 메일 주소는 LinkedIn에서 거절된다)

### 3-3. Meta(Facebook, Instagram, Threads)

| 항목 | 내용 |
|---|---|
| 심사 필요 | 요청하는 모든 권한에 Advanced Access가 필요하다. 앱 심사와 **비즈니스 인증**을 모두 통과해야 한다. 승인 전에는 앱에 역할이 있는 사람(관리자, 개발자, 테스터)만 연결할 수 있다 |
| 앱 구성 | 한 앱은 Facebook 로그인과 Instagram 로그인 중 하나만 쓸 수 있다. **Instagram(Facebook 로그인)과 Instagram(Instagram 로그인)용 앱을 따로 만든다.** Threads는 "Threads use case"로 앱을 만든다 |
| 제출물 | 권한별 시연 영상과 사용 설명(복사해 붙인 설명은 안 된다), 심사자 접속 안내, 권한별로 최근 30일 안의 성공한 API 호출, 1024 아이콘, 개인정보처리방침 URL, 앱 목적 "Clients", 카테고리, 연락 이메일 |
| 데이터 삭제 | 데이터 삭제 안내 URL이나 데이터 삭제 콜백 URL 중 하나가 필요하다. **앱에 콜백이 없으므로 `https://otalkpost.com`에 데이터 삭제 안내 페이지를 만든다.** 개인정보처리방침에도 삭제 요청 방법을 적는다 |
| 심사 기간 | 앱 심사는 "일주일 안에 결정". 비즈니스 인증 기간은 공식 문서에 없음. 동시에 3건, 30일에 15건까지 제출할 수 있다 |
| 승인 뒤 | 해마다 Data Use Checkup을 해야 API 접근이 유지된다 |
| 참고 | Business Manager로 페이지 권한을 받은 사용자의 Instagram 인사이트에는 `ads_management`, `ads_read`도 필요하다고 문서에 적혀 있다(현재 요청하지 않음). Threads 답글을 읽으려면 `threads_read_replies`가 필요하다(현재 요청하지 않음). 둘 다 이번 범위 밖이며 필요할 때 따로 판단한다 |
| 문서 | [접근 수준](https://developers.facebook.com/docs/graph-api/overview/access-levels), [앱 심사](https://developers.facebook.com/docs/app-review), [제출 안내](https://developers.facebook.com/documentation/resp-plat-initiatives/individual-processes/app-review/submission-guide), [비즈니스 인증](https://developers.facebook.com/docs/development/release/business-verification), [Instagram 앱 심사](https://developers.facebook.com/docs/instagram-platform/app-review), [Threads 시작](https://developers.facebook.com/docs/threads/get-started), [데이터 삭제 콜백](https://developers.facebook.com/docs/development/create-an-app/app-dashboard/data-deletion-callback) |

### 3-4. TikTok

| 항목 | 내용 |
|---|---|
| 심사 필요 | ① 운영 전 앱 심사 ② Direct Post용 Content Posting API 감사. 감사 전에는 모든 게시물이 **비공개**로 올라가고, 24시간에 5명까지만 게시할 수 있다 |
| 제출물 | 웹 URL, 약관 URL, 개인정보처리방침 URL의 도메인 인증(또는 서명 파일 업로드). 완성된 외부 웹사이트. 시연 영상 최대 5개(각 50MB, 요청한 모든 범위를 보여 줘야 하고 화면의 도메인이 제출한 URL과 같아야 한다). 범위별 사용 설명. 1024 아이콘. SNS 이름을 넣지 않은 앱 이름 |
| 게시 화면 요건 | 크리에이터 닉네임 표시, **기본값 없는** 공개 범위 선택, 꺼진 상태로 시작하는 상호작용 설정, 상업 콘텐츠 표시, 음악 사용 동의. 원본 TryPost가 이미 구현한 화면이므로 심사 전에 그대로인지 확인한다 |
| 심사 기간 | 앱 심사 "며칠에서 2주". 감사 기간은 공식 문서에 없음 |
| 문서 | [앱 만들기](https://developers.tiktok.com/doc/getting-started-create-an-app), [심사 지침](https://developers.tiktok.com/doc/app-review-guidelines), [Content Posting 시작](https://developers.tiktok.com/doc/content-posting-api-get-started), [콘텐츠 공유 지침](https://developers.tiktok.com/doc/content-sharing-guidelines) |

### 3-5. Google(YouTube, 비즈니스 프로필, Drive·Photos)

| 항목 | 내용 |
|---|---|
| OAuth 인증 | 공개 앱이 민감한 범위를 쓰면 민감 범위 인증이 필요하다. 모든 앱은 먼저 브랜드 인증을 받는다. 인증 전에는 "확인되지 않은 앱" 화면이 뜨고, **프로젝트 평생 신규 사용자 100명** 제한이 걸리며 초기화되지 않는다 |
| OAuth 제출물 | 운영(Production) 상태로 게시, Search Console로 인증한 홈페이지 도메인, **홈페이지와 같은 도메인**의 개인정보처리방침(Google 사용자 데이터 처리 내용 포함), 범위별 사유(더 좁은 범위로 안 되는 이유 포함), YouTube에 비공개 목록으로 올린 OAuth 동의 과정 영상 |
| 기간 | 브랜드 인증 2~3영업일, 민감 범위 약 10영업일(보장 아님) |
| YouTube 할당량 | 기본 할당량은 프로젝트 전체에서 하루 `videos.insert` 100회다. **모든 OtalkPost 고객이 나눠 쓰므로** 실제 운영에는 [할당량 확장 감사](https://support.google.com/youtube/contact/yt_api_form)가 필요하다. 미인증 프로젝트의 업로드도 비공개로 제한되지는 않는다 |
| 비즈니스 프로필 | [API 접근 신청 양식](https://support.google.com/business/contact/api_default)에서 "Application for Basic API Access"를 고르고 Cloud 프로젝트 번호를 적는다. 신청자는 **인증 후 60일 넘게 운영 중이고 웹사이트가 등록된** 비즈니스 프로필의 소유자나 관리자여야 한다. 승인 전 할당량은 0이다. `business.manage`도 OAuth 인증을 받는다. 기간은 공식 문서에 없음 |
| Drive·Photos 선택기 | `drive.file`은 민감하지 않은 범위라 기본 브랜드 인증만 필요하다. Google Photos API는 OAuth 인증 심사가 필요하다 |
| 앱 구성 | YouTube와 비즈니스 프로필은 이미 별도 OAuth 클라이언트로 나뉘어 있다(`google`, `google-business`). 미디어 선택기도 `google_media`로 따로 있다 |
| 문서 | [인증 종류](https://support.google.com/cloud/answer/13463817), [미인증 앱](https://support.google.com/cloud/answer/7454865), [민감 범위 인증](https://developers.google.com/identity/protocols/oauth2/production-readiness/sensitive-scope-verification), [YouTube 할당량과 감사](https://developers.google.com/youtube/v3/guides/quota_and_compliance_audits), [비즈니스 프로필 사전 요건](https://developers.google.com/my-business/content/prereqs), [Drive 권한](https://developers.google.com/workspace/drive/api/guides/api-specific-auth), [Photos 권한](https://developers.google.com/photos/overview/authorization) |

### 3-6. LinkedIn

| 항목 | 내용 |
|---|---|
| 개인 프로필 게시 | Products 탭에서 "Sign In with LinkedIn using OpenID Connect"와 "Share on LinkedIn"을 추가한다. 심사는 공식 문서에 없음. 회원당 하루 150회, 앱당 하루 100,000회 |
| 회사 페이지 게시 | **Community Management API**가 필요하다. Development 단계: 상업용 법인만 신청할 수 있고, 사업용 이메일, 법인명·주소·웹사이트·개인정보처리방침, 회사 LinkedIn 페이지 최고 관리자의 앱 인증이 필요하다. 앱 안에 LinkedIn·Microsoft 이름과 로고를 쓰면 안 된다. 하루 500회 제한, 12개월 안에 연동을 마쳐야 한다 |
| Standard 단계 | 연동을 마친 뒤 신청한다. 회사·제품 소개, 테스트 계정, 사용 사례별 고화질 시연 영상(OAuth, 페이지 게시, 댓글 표시, 분석), 데이터 보관 요건 준수 |
| 주의 | 거절되면 **같은 앱으로 다시 신청할 수 없고** 새 앱을 만들어야 한다. 기간은 공식 문서에 없음 |
| 문서 | [Share on LinkedIn](https://learn.microsoft.com/en-us/linkedin/consumer/integrations/self-serve/share-on-linkedin), [접근 확대](https://learn.microsoft.com/en-us/linkedin/marketing/increasing-access), [Community Management 심사](https://learn.microsoft.com/en-us/linkedin/marketing/community-management-app-review) |

### 3-7. Pinterest

| 항목 | 내용 |
|---|---|
| 심사 | ① Trial 접근 신청(비즈니스 계정, 인증된 이메일, 개발자 약관 동의, 앱 이름에 "Pinterest" 금지) ② Standard 승격(사용 사례, 개인정보처리방침 링크, **OAuth 과정을 포함한 실제 API 동작 영상**) |
| 승격 전 | Trial로 만든 핀과 보드는 만든 사람에게만 보인다 |
| 기간 | 공식 문서에 없음 |
| 문서 | [앱 연결](https://developers.pinterest.com/docs/getting-started/connect-app/), [접근 단계](https://developers.pinterest.com/docs/key-concepts/access-tiers/) |

### 3-8. X

| 항목 | 내용 |
|---|---|
| 심사 | 공식 문서에 앱 심사가 없다. console.x.com에서 앱을 만들고 콜백 URL을 정확히 등록한다 |
| 요금 | 사용한 만큼 내는 선불 크레딧이다. 게시물 작성 $0.015, **URL이 있는 게시물 $0.20**, 게시물 읽기 $0.005, 사용자 읽기 $0.010. 가격은 바뀔 수 있다 |
| 설정 | URL이 든 게시물이 13배 비싸므로 `X_DEFUSE_LINKS=true`(링크를 클릭할 수 없는 형태로 바꿈)를 쓸지 정한다 |
| 문서 | [개발자 앱](https://docs.x.com/fundamentals/developer-apps), [요금](https://docs.x.com/x-api/getting-started/pricing) |

### 3-9. 그 밖의 연동

| 서비스 | 내용 |
|---|---|
| Discord | 세 범위 모두 별도 승인이 필요 없다. 봇이 100개 서버를 넘으려면 인증이 필요하다. [OAuth2](https://docs.discord.com/developers/topics/oauth2) |
| Telegram | BotFather에서 `/newbot`으로 만든다. 심사가 없다. [봇 기능](https://core.telegram.org/bots/features) |
| Canva | 모든 Canva 사용자에게 열려면 Canva 심사가 필요하다. 공개 이름, 운영 redirect URL, 심사자 테스트 계정, 브랜드 지침 준수가 필요하다. [제출 체크리스트](https://www.canva.dev/docs/connect/submission-checklist/) |
| Unsplash | 데모 모드는 시간당 50회, 운영 승인 뒤 시간당 1,000회. 사진가와 Unsplash 출처 표시, `download_location` 호출 등 지침을 지킨다. 출처 링크의 `utm_source`가 지금 `trypost`로 고정돼 있으므로(`app/Services/UnsplashService.php`), OtalkPost의 Unsplash 앱을 등록할 때 그 앱 이름으로 바꾼다. [API 지침](https://help.unsplash.com/en/articles/2511245-unsplash-api-guidelines) |
| Giphy | 베타 키는 시간당 100회. 대시보드에서 운영 키로 올리고 "Powered By GIPHY"를 표시한다. [문서](https://developers.giphy.com/docs/api) |
| Mastodon, Bluesky | 중앙 심사가 없다. Mastodon은 인스턴스마다 앱이 자동 등록되고, Bluesky는 앱 비밀번호 방식이라 등록이 필요 없다 |
| ChatGPT | OtalkPost용 ChatGPT 앱을 OpenAI에 등록하기 전까지 앱의 ChatGPT 연결 버튼을 숨긴다. 등록하면 앱 링크를 넣고 다시 켠다 |

### 3-10. redirect URI

| 네트워크 | redirect URI |
|---|---|
| Facebook, Instagram(Facebook 로그인), Threads, Instagram | `https://app.otalkpost.com/accounts/{facebook,instagram-facebook,threads,instagram}/callback` |
| X, LinkedIn, TikTok, Pinterest, Discord, Mastodon | `https://app.otalkpost.com/accounts/{x,linkedin,tiktok,pinterest,discord,mastodon}/callback` |
| YouTube, Google 비즈니스 프로필 | `https://app.otalkpost.com/accounts/{youtube,google-business}/callback` |
| 로그인(Google, GitHub) | `https://app.otalkpost.com/auth/{google,github}/callback` |
| Canva, Google Drive·Photos | `https://app.otalkpost.com/integrations/{canva,google}/callback` |

## 4. 앱에서 바뀌는 연결 정보

리브랜딩 작업이 코드에서 바꾸는 값이다. 운영 서버의 `.env`도 같은 값으로 맞춘다.

| 환경 변수 | 값 |
|---|---|
| `APP_NAME` | `OtalkPost` |
| `APP_URL` | `https://app.otalkpost.com` |
| `MAIL_FROM_ADDRESS` | `no-reply@otalkpost.com`(제안) |
| `LEGAL_TERMS_URL`, `LEGAL_PRIVACY_URL` | `https://otalkpost.com/terms`, `https://otalkpost.com/privacy` |
| `TRYPOST_USER_AGENT` | `OtalkPost/1.0 (+https://otalkpost.com)` |

환경 변수 이름의 `TRYPOST_` 접두사는 원본과 맞추기 위해 그대로 둔다.

**`APP_NAME`을 바꿀 때 주의:** Redis 키 접두사(`REDIS_PREFIX`), 캐시 접두사(`CACHE_PREFIX`), Horizon 접두사(`HORIZON_PREFIX`)는 따로 정하지 않으면 `APP_NAME`에서 만들어진다.
이미 `TryPost`라는 이름으로 운영 중인 서버에서 `APP_NAME`만 바꾸면, 대기 중이거나 예약된 큐 작업이 옛 접두사에 남아 처리되지 않고 캐시도 비워진다.
그런 서버에서는 세 값을 옛 값(`trypost-database-`, `trypost-cache-`, `trypost_horizon:`)으로 고정하거나, 큐와 Horizon을 모두 비운 뒤 바꾼다. 처음부터 OtalkPost로 띄우는 서버는 신경 쓰지 않아도 된다.

## 5. 소스 공개(AGPL)

OtalkPost는 AGPL-3.0 소프트웨어인 TryPost를 고쳐서 운영한다. 그래서 이용자가 수정한 소스를 받을 수 있어야 한다.
저장소는 공개 상태이며, 앱 도움말 메뉴와 이메일 꼬리말에 저장소 링크를 둔다. 원저작권 고지와 `LICENSE.md`는 그대로 유지한다.
