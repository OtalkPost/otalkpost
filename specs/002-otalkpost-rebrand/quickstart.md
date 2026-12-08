# 002. OtalkPost 리브랜딩 검증 안내

구현이 명세를 만족하는지 처음부터 끝까지 확인하는 순서다. 명령은 저장소 루트에서 실행한다.
개발 호스트에 PHP와 `node_modules`가 없으면 명령 앞에 `docker compose exec app`을 붙인다.

## 0. 준비

```bash
docker compose up -d
docker compose exec app php artisan migrate --force
```

## 1. 남은 흔적 검사(SC-001, SC-002, SC-006)

```bash
php artisan test --compact tests/Unit/BrandLeftoversTest.php
```

기대 결과: 통과. 확인용으로 `lang/ko/auth.php`의 아무 값에 `TryPost`를 넣고 다시 실행하면, 파일과 키를 짚으며 실패해야 한다. 확인한 뒤 되돌린다.

## 2. 문구와 이메일(SC-001, SC-002, SC-004)

```bash
php artisan test --compact tests/Feature/App/SingleLineCopyTest.php tests/Feature/App/LocalizationParityTest.php \
  tests/Feature/App/Mail/MailRenderingTest.php tests/Feature/App/Mail/MailLocalizationTest.php \
  tests/Feature/App/Offer/OfferCopyTest.php
cd maizzle && npm run build && cd ..
git diff --stat resources/views/mail/
```

기대 결과: 모두 통과. 이메일 Blade는 Maizzle 빌드로만 바뀐다.

## 3. MCP 연결(US3, 계약의 MCP 서버 표)

```bash
php artisan test --compact tests/Feature/App/Mcp tests/Feature/App/WellKnownTest.php tests/Feature/App/McpPromptTest.php
php artisan route:list --name=mcp.trypost
```

기대 결과: 테스트 통과, 라우트 경로가 `mcp/otalkpost`.

## 4. 전체 품질 게이트(SC-005)

```bash
vendor/bin/pint --dirty --format agent
npm run format:check && npm run lint && npm run build
./vendor/bin/pest --compact --parallel
./vendor/bin/pest tests/Browser --compact --parallel --processes=3
```

기대 결과: `verification.md`에 기록한 리브랜딩 전 기준선과 비교해 새 실패가 0개다.

## 5. 화면 확인(US1, US4)

`http://localhost:8000`에서 다음을 직접 본다. 언어는 한국어와 영어, 그리고 문구가 가장 긴 독일어로 바꿔 가며 본다.

- 로그인·가입: 로고와 탭 제목이 OtalkPost다. 리뷰는 원문 그대로다(FR-014).
- 사이드바와 도움말 메뉴: 마크와 이름, 문서·GitHub 링크의 주소, 커뮤니티 링크와 상태 배지가 없는 것.
- 채널 연결 안내: 임시 마크와 "OtalkPost 팀" 서명.
- 설정 > MCP와 AI 초대 카드: 연결 주소 `/mcp/otalkpost`, ChatGPT 항목 없음.
- What's New: 항목 없이 오류 없이 열린다.
- 이메일: `http://localhost:8025`(Mailpit)에서 비밀번호 재설정 메일을 받아 보낸 사람, 로고, 꼬리말을 본다.

## 6. 기존 데이터(SC-007)

리브랜딩 전 커밋에서 게시물과 설정을 만든 뒤 이 브랜치로 바꿔 앱을 다시 연다. 게시물, 분석의 출처 표시, 브라우저에 저장된 설정이 그대로 열리는지 본다.
