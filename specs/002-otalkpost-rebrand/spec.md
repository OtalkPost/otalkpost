# Feature Specification: OtalkPost 리브랜딩

**Feature Branch**: `002-otalkpost-rebrand`

**Created**: 2026-12-08

**Status**: Draft

**Input**: User description: "OtalkPost 리브랜딩. 승인된 설계 문서 spec-docs/otalkpost-rebrand-design.md를 명세로 옮긴다. 기능 브랜치는 이미 만든 002-otalkpost-rebrand를 그대로 쓴다."

설계 근거와 사용자 결정은 [설계 문서](../../spec-docs/otalkpost-rebrand-design.md)에, 코드 밖의 준비 사항은 [운영 준비 목록](../../spec-docs/otalkpost-launch-checklist.md)에 있다.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - 고객이 앱에서 OtalkPost 브랜드만 본다 (Priority: P1)

한국 고객이 OtalkPost 앱에 가입하고 게시물을 만들고 분석을 본다. 어느 화면, 어느 언어에서도 서비스 이름은 OtalkPost이고 로고는 OtalkPost 마크다.
다른 회사의 이름이나 그 회사 사람의 사진과 서명은 나오지 않는다. 단, 로그인·가입 화면과 플랜 단계의 고객 리뷰는 개발 기간 동안 예외다.

**Why this priority**: 고객이 가장 자주 보는 곳이고, 다른 회사 이름이 보이면 서비스 신뢰가 무너진다.

**Independent Test**: 16개 언어로 바꿔 가며 주요 화면을 열고, 화면 문구와 로고, 브라우저 탭 제목과 아이콘에 TryPost가 없는지 확인한다.

**Acceptance Scenarios**:

1. **Given** 한국어를 쓰는 고객이 로그인한 상태, **When** 사이드바, 게시물 작성, 채널 연결 안내, 분석, 설정 화면을 연다, **Then** 서비스 이름은 모두 OtalkPost이고 로고는 OtalkPost 마크다.
2. **Given** 고객이 채널 연결 안내 화면을 연다, **When** 안내문 아래의 서명을 본다, **Then** OtalkPost 마크와 "OtalkPost 팀" 서명이 보이고 다른 회사 사람의 사진은 없다.
3. **Given** 고객이 분석 차트나 게시 기록 이미지를 공유한다, **When** 이미지를 내려받는다, **Then** 이미지의 로고와 이름, 파일 이름이 OtalkPost다.
4. **Given** 어떤 언어를 고른 고객, **When** 버튼, 탭, 메뉴 항목을 본다, **Then** OtalkPost로 바뀌어 길어진 문구도 한 줄에 들어간다.

---

### User Story 2 - 고객이 받는 이메일이 OtalkPost에서 온다 (Priority: P2)

고객이 가입 인증, 비밀번호 재설정, 게시 결과, 승인 요청, 초대 이메일을 받는다. 보낸 사람 이름, 머리말 로고, 본문, 꼬리말이 모두 OtalkPost이고
링크는 OtalkPost의 주소로만 이어진다.

**Why this priority**: 이메일은 앱 밖에서 브랜드를 대표하고, 잘못된 링크는 고객을 다른 회사로 보낸다.

**Independent Test**: 모든 종류의 이메일을 16개 언어로 렌더링해 보낸 사람 이름, 로고, 본문, 꼬리말 링크를 확인한다.

**Acceptance Scenarios**:

1. **Given** 고객에게 보내는 이메일, **When** 받은 편지함에서 연다, **Then** 보낸 사람 이름과 머리말 로고, 저작권 표시가 OtalkPost다.
2. **Given** 이메일 꼬리말, **When** 링크를 누른다, **Then** OtalkPost 홈페이지나 OtalkPost 소스 저장소로 이어지고, 준비되지 않은 커뮤니티와 SNS 링크는 없다.

---

### User Story 3 - 고객이 AI 앱을 OtalkPost에 연결한다 (Priority: P3)

고객이 Claude 등 AI 앱에 OtalkPost를 연결한다. 앱이 안내하는 연결 주소와, AI 앱 안에 보이는 서비스 이름, 도구 설명, 로그인 안내가 모두 OtalkPost다.
OtalkPost용 ChatGPT 앱이 아직 없으므로 ChatGPT 연결은 보이지 않는다.

**Why this priority**: AI 연결은 이 제품의 핵심 기능이고, 연결 주소는 출시 뒤 바꾸면 고객의 연결이 끊어진다.

**Independent Test**: AI 연결 설정 화면과 초대 카드를 열어 연결 주소와 앱 목록을 확인하고, 연결 주소로 서버 정보와 도구 목록을 받아 이름과 설명을 확인한다.

**Acceptance Scenarios**:

1. **Given** AI 연결 설정 화면, **When** 연결 주소를 본다, **Then** 주소는 `https://app.otalkpost.com/mcp/otalkpost` 형태다.
2. **Given** AI 앱이 연결 주소로 서버 정보와 도구 목록을 요청한다, **When** 응답을 받는다, **Then** 서버 이름과 도구 설명에 TryPost가 없다.
3. **Given** AI 연결 안내와 초대 카드, **When** 연결할 앱 목록을 본다, **Then** ChatGPT 항목과 버튼이 없고, 다른 회사의 ChatGPT 앱으로 가는 링크도 없다.

---

### User Story 4 - 도움과 문서, 지원이 OtalkPost로 이어진다 (Priority: P4)

고객이 도움말 메뉴, 미디어 제한 안내, 채널 연결 안내에서 문서를 열거나, 차단된 계정 화면에서 지원팀에 연락한다.
모든 연결은 OtalkPost의 문서 사이트, 지원 메일, 소스 저장소로 간다.

**Why this priority**: 잘못된 연결은 고객을 다른 회사의 지원 창구로 보낸다. 다만 문서 사이트는 아직 준비 중이라 우선순위가 낮다.

**Independent Test**: 앱에서 바깥으로 나가는 모든 링크를 모아 도메인을 확인한다.

**Acceptance Scenarios**:

1. **Given** 도움말 메뉴, **When** 항목을 본다, **Then** 문서 링크는 `https://docs.otalkpost.com`, 소스 링크는 `https://github.com/OtalkPost/otalkpost`이고, 커뮤니티 링크와 상태 페이지 배지는 없다.
2. **Given** 차단된 계정 화면, **When** 지원 연락처를 누른다, **Then** `team@okr.best`로 메일을 쓴다.
3. **Given** 설정 화면의 버전 표시, **When** 버전 링크를 누른다, **Then** OtalkPost 저장소의 해당 커밋으로 이어진다.

---

### User Story 5 - 운영자가 원본 변경을 받아도 브랜드가 유지된다 (Priority: P5)

운영자가 원본(TryPost)의 새 변경을 받아 온다. 새 문구에 TryPost가 들어 있으면 반영 직후 검사가 이를 알려 준다.
기존 데이터와 외부 연동(결제, 저장된 게시물 출처, 브라우저에 저장된 설정)은 리브랜딩 뒤에도 그대로 동작한다.

**Why this priority**: 리브랜딩을 한 번 하고 끝내지 않고, 원본을 계속 받으면서도 브랜드를 지키기 위해서다.

**Independent Test**: 번역 파일에 TryPost가 든 문구를 하나 넣고 검사를 실행해 실패하는지 확인한다. 리브랜딩 전에 만든 데이터로 앱을 열어 동작을 확인한다.

**Acceptance Scenarios**:

1. **Given** 원본에서 받은 새 번역 문구에 TryPost가 들어 있다, **When** 반영 직후 검사를 실행한다, **Then** 검사가 그 문구를 짚으며 실패한다.
2. **Given** 리브랜딩 전에 만든 게시물, 구독, 브라우저 저장 설정, **When** 리브랜딩 뒤 앱을 쓴다, **Then** 모두 이전처럼 동작하고, 출처 표시에는 OtalkPost가 보인다.

---

### Edge Cases

- 실제 고객이 TryPost에 대해 쓴 리뷰 문구는 바꾸지 않는다. 고객 리뷰를 교체하기 전에는 공개 출시하지 않는다.
- 문서 사이트가 아직 열리지 않아도 링크는 OtalkPost 문서 주소를 가리킨다. 다른 회사의 문서로 우회하지 않는다.
- 어떤 언어에서 OtalkPost로 바뀐 버튼이나 메뉴 문구가 한 줄을 넘으면, 그 언어의 문구를 줄인다. 잘라 내거나 칸을 넓히지 않는다.
- 변경 소식(What's New)에 원본의 소식이 남지 않는다. 소식이 하나도 없을 때도 메뉴와 화면이 오류 없이 동작한다.
- 저장된 데이터의 출처 값이 원본 이름으로 기록돼 있어도, 화면에는 OtalkPost로 표시된다.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: 앱의 모든 화면 문구는 16개 언어 모두에서 서비스 이름을 OtalkPost로 표시해야 한다. 고객 리뷰 문구는 예외다(FR-014).
- **FR-002**: 앱 로고, 브라우저 탭 아이콘과 제목, 홈 화면 아이콘, 공유 이미지의 로고는 OtalkPost 임시 마크와 이름을 써야 한다.
- **FR-003**: 원본 창업자의 이름, 사진, 서명은 화면에 나오지 않아야 한다. 채널 연결 안내의 서명은 OtalkPost 마크와 "OtalkPost 팀"이어야 한다.
- **FR-004**: 모든 이메일의 보낸 사람 이름, 머리말 로고, 본문, 꼬리말, 저작권 표시는 OtalkPost여야 한다.
- **FR-005**: 이메일 꼬리말에는 OtalkPost 홈페이지와 OtalkPost 소스 저장소 링크만 있어야 하며, 준비되지 않은 커뮤니티·SNS 링크는 없어야 한다.
- **FR-006**: 문서 링크는 `https://docs.otalkpost.com` 아래 주소를, 지원 연락처는 `team@okr.best`를, 소스 링크는 `https://github.com/OtalkPost/otalkpost`를 가리켜야 한다.
- **FR-007**: 도움말 메뉴에서 커뮤니티 링크와 서비스 상태 배지를 빼야 한다.
- **FR-008**: AI 앱이 쓰는 연결 주소는 `/mcp/otalkpost`여야 하고, AI 앱에 보이는 서버 이름, 도구 설명, 로그인 안내는 OtalkPost여야 한다.
- **FR-009**: OtalkPost용 ChatGPT 앱이 등록되기 전까지, ChatGPT 연결 항목과 버튼은 어디에도 나오지 않아야 한다.
- **FR-010**: 고객이 내려받는 파일(분석 내보내기, 공유 이미지)의 이름은 `otalkpost`로 시작해야 한다.
- **FR-011**: 외부 서비스에 보내는 요청의 클라이언트 표시(User-Agent)는 OtalkPost와 OtalkPost 홈페이지를 밝혀야 한다.
- **FR-012**: 앱 주소, 약관, 개인정보처리방침, 발신 주소의 기본값은 OtalkPost 주소여야 한다(앱 `https://app.otalkpost.com`, 약관 `https://otalkpost.com/terms`, 개인정보처리방침 `https://otalkpost.com/privacy`, 발신 `no-reply@otalkpost.com`).
- **FR-013**: 변경 소식에서 원본의 소식을 모두 빼야 하며, 소식이 없어도 기능은 켜진 채 오류 없이 동작해야 한다.
- **FR-014**: 로그인·가입 화면과 플랜 단계의 고객 리뷰는 원문 그대로 두어야 한다. 공개 출시 전에 베타 사용자 리뷰로 교체한다(이번 범위 밖).
- **FR-015**: 저장된 데이터와 외부 연동이 의존하는 내부 식별자는 바꾸지 않아야 한다. 리브랜딩 전에 만든 데이터, 구독, 브라우저 저장 설정, 세션은 그대로 동작해야 한다.
- **FR-016**: 번역 파일, 이메일 템플릿, AI 도구 설명에 TryPost가 다시 들어오면 자동 검사가 실패해야 한다. 고객 리뷰 문구와 코드 식별자는 검사에서 제외한다.
- **FR-017**: 저장소 소개 문서는 OtalkPost를 소개하고, TryPost를 기반으로 한 AGPL-3.0 소프트웨어라는 사실과 원본 저장소를 밝혀야 한다. 원저작권 고지와 라이선스 파일은 그대로 유지해야 한다.

### Key Entities

- **브랜드 표기**: 서비스 이름(OtalkPost), 임시 마크, 주소 묶음(홈페이지, 앱, 문서, 지원 메일, 저장소). 화면, 이메일, AI 연결, 내려받는 파일이 함께 쓴다.
- **번역 문구**: 16개 언어의 고객용 문장. 키는 그대로 두고 값만 바뀐다.
- **내부 식별자**: 저장된 데이터와 외부 연동이 의존하는 이름(출처 값, 설정 키, 결제 메타데이터 키, 브라우저 저장 키, 환경 변수 이름). 바꾸지 않는다.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 16개 언어의 고객용 문구에 TryPost가 0건이다(고객 리뷰 문구 제외).
- **SC-002**: 이메일 템플릿 전체와 AI 앱에 보이는 서버 정보, 도구 설명에 TryPost가 0건이다.
- **SC-003**: 앱과 이메일에서 바깥으로 나가는 링크 가운데 TryPost 도메인(`trypost.it` 및 그 하위 도메인)이나 원본 조직의 저장소·채널로 가는 링크가 0건이다. 고객 리뷰 영역의 리뷰 사이트 링크는 FR-014에 따라 예외다.
- **SC-004**: 16개 언어 모두에서 버튼, 탭, 메뉴 항목 문구가 정해진 길이 예산 안에 들어간다.
- **SC-005**: 리브랜딩 전 기준선에서 통과하던 자동 테스트가 리브랜딩 뒤에도 모두 통과한다(새 실패 0건).
- **SC-006**: TryPost가 든 문구를 번역 파일에 하나 넣으면 자동 검사가 그 문구를 짚으며 실패한다.
- **SC-007**: 리브랜딩 전에 만든 게시물, 구독, 저장된 설정이 리브랜딩 뒤에도 100% 그대로 열리고 동작한다.

## Assumptions

- 최종 로고가 없으므로 원형 바탕에 "O"를 넣은 임시 마크를 쓰고, 파일 이름은 그대로 둔 채 나중에 파일만 바꾼다.
- 한국어 조사는 두 이름 모두 '포스트'(모음)로 끝나게 읽히므로 기존 문장의 조사(가, 를, 는 등)를 그대로 쓸 수 있다.
- 문서 사이트, 발신 도메인, 약관 페이지는 코드 밖에서 준비한다([운영 준비 목록](../../spec-docs/otalkpost-launch-checklist.md)).
- 개발 기간에는 고객 리뷰를 원문 그대로 둔다. 공개 출시 전 교체는 별도 작업이다.
- 비로그인 방문자의 기본 언어, 원화 가격, SNS 개발자 앱 등록과 심사는 이번 범위가 아니다.
- 개발 문서(AGENTS.md, 규칙 파일, 릴리스 기록, 테스트 코드)에 남은 TryPost는 내부 기록이므로 바꾸지 않는다.
- 아직 고객이 없으므로 AI 연결 주소 변경으로 끊어지는 기존 연결은 없다.
