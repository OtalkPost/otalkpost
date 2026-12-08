# 002. OtalkPost 리브랜딩 데이터 모델

이 기능은 데이터베이스 구조를 바꾸지 않는다. 다루는 것은 화면과 외부 연결에 쓰는 값과, 바꾸지 않을 식별자다.

## 브랜드 표기

| 항목 | 값 | 쓰는 곳 |
|---|---|---|
| 서비스 이름 | `OtalkPost` | 번역 문구, 앱 로고, 이메일, MCP 서버 이름, 관리자 화면 |
| 홈페이지 | `https://otalkpost.com` | 이메일 머리말·꼬리말, User-Agent |
| 앱 | `https://app.otalkpost.com` | `APP_URL` 기본값, `WEBHOOK_URL` 기본값 |
| 문서 | `https://docs.otalkpost.com` | `lib/app/docs.ts`의 `DOCS_URL`과 하위 경로 |
| 지원 메일 | `team@okr.best` | 차단된 계정 화면 |
| 발신 주소 | `no-reply@otalkpost.com` | `MAIL_FROM_ADDRESS` 기본값 |
| 발신자 이름 | `OtalkPost` | `MAIL_FROM_NAME` 기본값 |
| 약관 | `https://otalkpost.com/terms` | `LEGAL_TERMS_URL` 기본값 |
| 개인정보처리방침 | `https://otalkpost.com/privacy` | `LEGAL_PRIVACY_URL` 기본값 |
| 소스 저장소 | `https://github.com/OtalkPost/otalkpost` | 도움말 메뉴, 이메일 꼬리말, 설정 버전 링크, README |
| MCP 주소 경로 | `/mcp/otalkpost` | `routes/ai.php` |
| User-Agent | `OtalkPost/1.0 (+https://otalkpost.com)`, 링크 미리보기 `OtalkPostBot/1.0 (+https://otalkpost.com)` | `config/trypost.php`, `SafeHttpFetcher` |
| 내려받는 파일 접두사 | `otalkpost-` | 인사이트 CSV, 게시 기록 공유 이미지 |

## 바꾸지 않는 식별자

리브랜딩 전에 만든 데이터와 외부 연동이 의존하므로 그대로 둔다(FR-015, constitution 원칙 VIII).

| 식별자 | 예 | 바꾸면 생기는 문제 |
|---|---|---|
| enum 값 | `Post\Origin::TryPost = 'trypost'`, `Analytics\PublicationOrigin::TryPost` | 저장된 게시물과 분석 데이터의 출처를 읽지 못한다 |
| Stripe 메타데이터 키 | `trypost_offer_id`, `trypost_plan_slug`, `trypost_interval` | 구독과 청구서를 오퍼에 연결하지 못한다 |
| 브라우저 저장소 키 | `trypost:<user id>` | 사용자의 초안, 투어, 설정이 사라진다 |
| 설정 네임스페이스와 환경 변수 | `config('trypost.*')`, `TRYPOST_*` | 원본 동기화 충돌이 크게 늘고 운영 설정이 깨진다 |
| 세션 쿠키 기본값 | `trypost-session` | 모든 사용자가 로그아웃된다. 필요하면 `SESSION_COOKIE` 환경 변수로 바꾼다 |
| `APP_NAME`에서 만들어지는 Redis·캐시·Horizon 접두사 | `trypost-database-`, `trypost-cache-`, `trypost_horizon:` | 운영 중인 서버에서 `APP_NAME`만 바꾸면 대기 중인 큐 작업과 캐시를 잃는다. [운영 준비 목록](../../spec-docs/otalkpost-launch-checklist.md) 4절 참조 |
| 라우트 이름 | `mcp.trypost` | 원본 코드와 테스트가 이 이름으로 주소를 만든다 |
| 클래스명, 번역 키, 파일 경로 | `TryPostServer`, `by_trypost`, `public/images/trypost/` | 원본 동기화 충돌이 늘어난다 |

## 화면 표시 규칙

- 출처 값 `trypost`는 화면에 "OtalkPost"로 표시한다(`TopPosts.vue`, 번역 문구).
- 고객 리뷰 문구(`auth.reviews.*`)는 원문 그대로 표시한다(FR-014).
