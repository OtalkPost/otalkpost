<p align="center">
  <img src="public/images/trypost/logo-light.png" alt="OtalkPost" width="190">
</p>

<h1 align="center">사람과 AI 에이전트가 함께 쓰는 소셜 미디어 예약 게시 서비스</h1>

<p align="center">
  <a href="https://otalkpost.com"><b>OtalkPost</b></a> &nbsp;&bull;&nbsp;
  <a href="https://app.otalkpost.com">앱</a> &nbsp;&bull;&nbsp;
  <a href="https://docs.otalkpost.com">문서</a> &nbsp;&bull;&nbsp;
  <a href="mailto:team@okr.best">문의</a>
</p>

---

OtalkPost는 여러 소셜 네트워크의 게시물을 한곳에서 작성하고 예약하고 발행하는 서비스입니다.
팀은 웹 앱의 작성기, 캘린더, 게시 대기열, 승인 기능으로 일하고, Claude 같은 AI 앱은 MCP와 REST API로 같은 일을 합니다.

## 주요 기능

- **작성기:** 한 번 쓰고 네트워크마다 맞게 다듬으며, 게시물마다 미리보기를 봅니다.
- **캘린더와 게시 대기열:** 채널마다 게시 시간을 정해 두면 새 게시물이 다음 빈 시간에 들어갑니다.
- **승인:** 승인이 필요한 구성원의 게시물은 관리자가 승인한 뒤 발행됩니다.
- **워크스페이스:** 고객이나 브랜드마다 채널, 구성원, 설정을 나눕니다.
- **AI 연결(MCP)과 REST API:** AI 앱과 스크립트가 게시물 작성, 예약, 미디어 업로드, 분석 조회를 합니다.
- **분석:** 채널과 게시물별 팔로워, 도달, 참여를 이전 기간과 비교합니다.

지원 네트워크: Instagram, TikTok, LinkedIn, X, YouTube, Facebook, Threads, Pinterest, Bluesky, Mastodon, Discord, Telegram, Google 비즈니스 프로필.

## 개발 환경

Docker Compose로 실행합니다. 처음 실행하면 의존성 설치, 마이그레이션, 키 생성이 자동으로 진행됩니다.

```bash
docker compose up -d --build
```

앱은 http://localhost:8000, 메일 확인(Mailpit)은 http://localhost:8025 에서 엽니다.
개발 절차와 품질 게이트는 [운영 문서](spec-docs/workflow.md)를 따릅니다.

## 원본과 라이선스

OtalkPost는 [TryPost](https://github.com/trypostit/trypost)(Paulo Castellano 외 기여자, AGPL-3.0)를 기반으로 수정한 소프트웨어입니다.
이 저장소도 [GNU Affero General Public License v3.0](LICENSE.md)을 따릅니다. 수정한 버전을 네트워크 서비스로 제공하므로,
이용자는 이 저장소(https://github.com/OtalkPost/otalkpost)에서 서비스에 쓰인 소스 전체를 받을 수 있습니다(AGPL 13조).
원본의 라이선스 문서([LICENSE.md](LICENSE.md))와 저자 정보(`composer.json`)는 그대로 유지합니다.
