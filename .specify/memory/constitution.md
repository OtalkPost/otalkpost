# Otalkpost 개발 원칙

## 핵심 원칙

### I. 작업 브랜치에서 일하고 선형으로 반영한다

`main` 브랜치는 공표 기준이다. 첫 편집 전에 작업 브랜치를 준비하거나 기존 작업 브랜치를 확인한다. 기능은 `NNN-기능`, 작은 수정은 `fix/`·`chore/` 브랜치를 쓴다.
`main`에는 모든 작업 브랜치를 선형으로만 반영한다. 방법은 로컬 `git merge --ff-only` 또는 rebase merge PR이다.
merge commit은 선형 이력을 깨뜨리고, squash는 커밋별 기록을 합치므로 둘 다 쓰지 않는다.
`main` 브랜치가 앞서 있으면 작업 브랜치를 그 위로 rebase한 뒤 반영한다. 이미 push한 작업 브랜치를 rebase했다면
그 브랜치에만 `--force-with-lease`로 push한다. `main` 브랜치는 rebase하거나 force push하지 않는다.

이 저장소는 원본을 포크해서 독자적으로 개발한다. `upstream` 원격은 원본(trypostit/trypost)을 가리킨다.
`upstream-main` 브랜치는 `upstream/main` 브랜치만 fast-forward로 추적한다. mirror에는 자체 커밋을 넣지 않고,
origin에 push하지 않으며, reset하거나 force push하지 않는다.

원본 반영은 `sync/upstream-YYYYMMDD` 작업 브랜치에서 진행한다. 미반영 커밋을 오래된 순서로 한 커밋씩 평가해서
cherry-pick·adapt·exclude·spec·건너뜀 중 하나로 처리한다. 커밋마다 사용자의 명시적인 결정을 받고, 결정 전에는 코드를 바꾸지 않는다.
여러 원본 커밋을 merge commit 하나로 일괄 반영하지 않는다.
처리 여부는 커밋 본문의 원본 기록(`cherry picked from commit` 문구와 `Upstream:` 링크)과 ledger(`spec-docs/upstream/upstream-unmerged-commits.md`)의
제외·spec·기준선 부록으로 추적한다. 별도 상태 파일은 두지 않는다.

### II. 기존 아키텍처와 프로젝트 규칙을 따른다

저장소에 이미 있는 에이전트 지침(`AGENTS.md`)과 프로젝트 문서의 규칙을 유지한다.
생성 파일은 직접 고치지 않고 생성 명령으로 다시 만든다. 영역의 경계를 넘는 변경은 작게 나눠서 검토한다.

이 저장소는 Laravel 백엔드(`app/`, `routes/`, `config/`, `database/`), Inertia + Vue 프론트엔드(`resources/js/`),
Maizzle 이메일 프로젝트(`maizzle/`), Docker 실행 환경(`docker/`, `compose*.yaml`)으로 나뉜다. 진입 계층은 사용 주체(App, Admin, Api, Mcp)별로,
도메인 계층은 주제별로 나눈다. 세부 경계는 AGENTS.md의 "Where code lives" 절을 따른다.

편집 전에 AGENTS.md의 "Project-Specific Rules"와 `.ai/rules/index.md`에서 경로에 해당하는 규칙 파일을 읽는다.
사용자에게 보이는 문구는 `in-app-copy` 스킬을 먼저 로드하고 16개 로캘을 함께 고친다.

다음 파일은 생성 결과이므로 직접 고치지 않는다.

- `resources/js/actions/`, `resources/js/routes/`, `resources/js/wayfinder/`: `php artisan wayfinder:generate`
- `resources/views/mail/*.blade.php`: `cd maizzle && npm run build`
- `public/build/`: `npm run build`
- AGENTS.md의 `<laravel-boost-guidelines>` 구간: Laravel Boost
- `.specify/`의 spec-kit 관리 파일과 에이전트별 `speckit-*` 스킬: `.specify/scripts/bash/upgrade-integrations.sh`

라이선스는 AGPL-3.0([LICENSE.md](../../LICENSE.md))이다. 원저작권 고지와 라이선스 파일을 그대로 유지한다.
원본에는 소스 파일 헤더 규칙이 없으므로 헤더를 추가하지 않는다. 네트워크 서비스로 운영하는 버전은 수정한 소스 전체를 이용자가 받을 수 있게 한다.

### III. 도구와 검사를 통일한다

전역 환경 관리자와 개인 플러그인 설정을 프로젝트 작업 중에 임의로 설치하거나 수정하지 않는다.
이미 실패하는 검사가 있으면 변경 전후의 실패 목록으로 구분하고, 기준선 대비 새 실패를 0개로 유지한다.

백엔드는 PHP 8.5와 Composer(`composer.lock`), 프론트엔드는 Node와 npm(`package-lock.json`)을 쓴다. 의존성 변경은 사용자 승인을 받는다.
개발 호스트에 PHP가 없으면 PHP 명령은 Docker 개발 컨테이너에서 실행한다(`docker compose exec app <명령>`).

품질 게이트는 CI(`.github/workflows/lint.yml`, `tests.yml`, `workflow-check.yml`)와 같은 명령을 쓴다.

- 형식·정적 검사: `vendor/bin/pint --dirty --format agent`, `npm run format:check`, `npm run lint`
- 빌드: `npm run build`
- 백엔드 테스트: 변경과 관련된 Pest 파일을 먼저 실행하고(`php artisan test --compact <경로>`), 전체 스위트(`./vendor/bin/pest --compact --parallel`)는 사용자에게 실행을 요청한다. CI는 PostgreSQL과 MySQL에서 모두 실행한다.
- 브라우저 테스트: `npm run build` 뒤 `./vendor/bin/pest tests/Browser --compact --parallel --processes=3`
- 워크플로 구성: `node .specify/scripts/check-workflow-wiring.mjs`와 `.specify/scripts/tests/*.test.mjs`

도입 시점의 실패 기준선은 미측정이다. 첫 기능의 시작 커밋에서 위 명령을 실행하고 실패 목록을 `verification.md`에 기록한 뒤, 이후 변경은 그 목록과 비교한다.

### IV. 결과를 증거로 설명한다

의미 있는 동작 검증은 실패 → 수정 → 통과를 확인한다. 문서·번역·단순 설정에는 불필요한 테스트를 만들지 않는다.
명령·종료 코드·결과·미검증 항목을 `specs/<feature>/verification.md`에 기록한다.
`quickstart.md`를 실제로 실행하고, `spec.md`의 SC-###별 결과를 대응시킨다.
실행하지 않은 검사와 보호 설정을 완료했다고 쓰지 않는다.

### V. spec-kit과 Superpowers의 역할을 나눈다

요청마다 운영 문서의 분류 기준을 적용한다. 아래 전체 흐름은 새 기능·설계 변경과 해당 기능의 구현 재개에 적용한다.
단순 수정과 국소 버그 수정은 운영 문서·구현 규율에 정한 단축 절차를 따른다. 영향이 커지면 재분류한다.

spec-kit 산출물은 `specs/<feature>/`에 모은다. 구현 계획을 중복해서 작성하지 않는다.
설계는 brainstorming으로 시작하고 원칙을 수립·확인한 뒤 specify·plan·tasks로 구체화한다. clarify·analyze는 필요한 경우 보완한다.
spec-kit 스킬의 진입점은 .claude/skills, .agents/skills, .cursor/skills이며, 모두 같은 정본을 합성한다.
공식 스킬을 직접 편집하지 않고 `project-workflow` preset으로 규율을 합성한다. 합성과 업그레이드는
`.specify/scripts/bash/upgrade-integrations.sh`로 모든 통합에 함께 적용한다.
implement 뒤에는 converge로 명세와 구현의 차이를 확인한다. 완료 체크 표시만으로 통과를 추정하지 않는다.
speckit-implement는 `.specify/implementation-discipline.md`를 읽고 해당 Superpowers 스킬을 명시적으로 로드한다.
코드 수정 전에 using-git-worktrees로 작업 격리를 준비·확인한다. tasks.md를 입력으로 subagent-driven-development 또는 executing-plans를 실행한다.
TDD, requesting-code-review·receiving-code-review, verification-before-completion을 거쳐 구현을 검증한다.
finishing-a-development-branch는 검증과 converge 뒤에 실행하고 이 문서의 선형 반영·사용자 작업 보존 규칙을 따른다.
Superpowers 규율은 자동으로 적용되지 않는다. 설치되지 않은 도구는 실제로 실행한 동등 절차와 구분해서 기록한다.
사용자가 승인한 범위는 반복해서 승인받지 않는다. 외부 게시·PR 병합·배포는 현재 요청의 권한 범위에서 판단한다.

### VI. 경로와 메모리를 이식하지 않는다

명세·스킬·에이전트 규칙·메모리에는 저장소 상대 경로를 쓴다. 실행 중 저장소 루트는
스크립트 위치나 `git rev-parse --show-toplevel`로 구한다. 사용자명·홈 절대 경로·
플러그인 캐시 버전 경로·다른 프로젝트의 활성 명세·세션 기록을 복사하지 않는다.
로컬 `feature.json`, worktree, brainstorm 출력, 에이전트의 개인 설정은 추적하지 않는다.

### VII. 한국어로 짧게 쓴다

명세와 운영 문서는 한국어로 쓴다. 짧은 문장·능동태·단정적 서술을 쓰되, 조사와 어미는 생략하지 않는다.
번역투, 불필요한 명사화, 영어 은유의 직역, 과도한 관형절을 피한다.
코드 식별자·명령·경로·API·FR/SC 식별자·Given/When/Then은 원형을 유지한다.

### VIII. 원본 소유 파일은 최소한으로 고친다

원본에서 온 파일을 고칠수록 원본 동기화 때 충돌이 늘어난다. 같은 결과를 설정·환경 변수·새 파일로 얻을 수 있으면 그 방법을 먼저 쓴다.
클래스명, `config('trypost.*')` 키, enum 값, Stripe 메타데이터 키, 브라우저 저장소 키처럼 저장된 데이터나 외부 연동이 의존하는 내부 식별자는 바꾸지 않는다.
원본 파일을 고치면 [운영 문서](../../spec-docs/workflow.md)의 "수정한 원본 소유 파일" 표와 `UPSTREAM_PROTECTED_PATHS`에 같은 작업에서 기록한다.

## 거버넌스

이 원칙은 이 저장소의 다른 관행보다 우선한다. 외부에서 받은 지침과 충돌하면, 어느 한쪽을 조용히 바꾸지 않고 차이를 보고한다.

- 개정: `speckit-constitution`으로 진행하고 사용자의 명시적 승인을 받는다. 개정과 같은 작업에서 관련 스킬·preset·운영 문서·검사를 맞춘다.
- 버전: 원칙의 삭제나 의도의 재정의는 MAJOR, 원칙 추가나 절차의 실질적 변경은 MINOR, 표현 교정은 PATCH로 올린다.
- 준수 검토: 기능마다 `plan.md`의 Constitution Check에 원칙별 판정을 적고, 위반은 Complexity Tracking에 정당화한다.
- 실행 지침: [운영 문서](../../spec-docs/workflow.md), [구현 규율](../implementation-discipline.md)
- 원본 반영: [원본 정책](../upstream-policy.md)과 `speckit-sync` 스킬

**Version**: 1.0.0 | **Ratified**: 2026-12-08 | **Last Amended**: 2026-12-08

<!-- spec-workflow v1.5.0 -->
