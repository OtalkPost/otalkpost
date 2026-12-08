# 002. 바깥에서 보이는 약속

고객, AI 앱, 외부 서비스가 기대하는 값이다. 구현 뒤 이 값과 다르면 실패로 본다.

## MCP 서버

| 항목 | 약속 |
|---|---|
| 연결 주소 | `{APP_URL}/mcp/otalkpost` |
| 보호 리소스 메타데이터 | `{APP_URL}/.well-known/oauth-protected-resource/mcp/otalkpost` |
| 인가 서버 메타데이터 | `{APP_URL}/.well-known/oauth-authorization-server/mcp/otalkpost` |
| `initialize` 응답의 서버 이름 | `OtalkPost` |
| 서버 설명(instructions)과 도구 설명 | `TryPost`가 없다 |
| ChatGPT 로그인 요청 안내 | `OtalkPost`로 로그인하라는 문장 |

## 앱에서 나가는 링크

| 위치 | 대상 |
|---|---|
| 도움말 메뉴의 문서 | `https://docs.otalkpost.com` |
| 도움말 메뉴의 소스(GitHub) | `https://github.com/OtalkPost/otalkpost` |
| 도움말 메뉴의 커뮤니티, 상태 배지 | 없음 |
| 미디어 제한 안내 | `https://docs.otalkpost.com/knowledge-base/media#<네트워크>` |
| 채널 연결 안내 | `https://docs.otalkpost.com/platforms/<네트워크>` |
| AI 연결 설정 문서 | `https://docs.otalkpost.com/ai/introduction` |
| 차단된 계정 화면의 지원 연락 | `mailto:team@okr.best` |
| 설정의 버전 링크 | `https://github.com/OtalkPost/otalkpost/commit/<해시>` |
| AI 연결 목록과 초대 카드 | ChatGPT 항목과 버튼 없음 |

고객 리뷰 영역의 G2 링크는 리뷰를 교체할 때까지 예외다(FR-014).

## 이메일

| 항목 | 약속 |
|---|---|
| 보낸 사람 | `OtalkPost <no-reply@otalkpost.com>`(환경 변수가 없을 때의 기본값) |
| 머리말 로고 링크 | `https://otalkpost.com`, 이미지 alt `OtalkPost` |
| 꼬리말 링크 | `https://otalkpost.com`, `https://github.com/OtalkPost/otalkpost`만 |
| 저작권 | `© <연도> OtalkPost` |

## 외부 서비스로 보내는 요청

| 요청 | User-Agent |
|---|---|
| SNS·외부 API 요청(`trypost.user_agent`) | `OtalkPost/1.0 (+https://otalkpost.com)` |
| 링크 미리보기·미디어 가져오기(`SafeHttpFetcher`) | `OtalkPostBot/1.0 (+https://otalkpost.com)` |

## 내려받는 파일

| 파일 | 이름 |
|---|---|
| 워크스페이스·채널 인사이트 CSV | `otalkpost-insights-…` |
| 게시 기록 공유 이미지 | `otalkpost-streak-<주>-weeks.png` |
