# 001. spec-workflow 도입 검증

- 검사 대상: `001-adopt-workflow` 브랜치의 작업 트리(기준 커밋 `a7c4653f`)
- 표준: spec-workflow v1.5.0, specify CLI 1.4.5, uv 0.9.28, Node 22.22.0, Git 2.54.0
- 검사일: 2026-12-08

## 성공 기준별 결과

| 기준 | 명령 | 종료 코드 | 결과 |
|---|---|---|---|
| SC-001 | `bash .specify/scripts/bash/upgrade-integrations.sh` (마지막에 구성 검사 실행) | 0 | `Workflow wiring OK: 3 integrations × 11 skills (fork)` |
| SC-002 | `node .specify/scripts/tests/workflow-env.test.mjs` | 0 | pass 6, fail 0 |
| SC-002 | `node .specify/scripts/tests/workflow-wiring.test.mjs` | 0 | pass 42, fail 0 |
| SC-002 | `node .specify/scripts/tests/upgrade-integrations.test.mjs` | 0 | pass 11, fail 0 |
| SC-002 | `node .specify/scripts/tests/agent-setup.test.mjs` | 0 | pass 11, fail 0 |
| SC-002 | `node .specify/scripts/tests/upstream-sync.test.mjs` | 0 | pass 34, fail 0 |
| SC-003 | `specify integration status --json` | 0 | status ok, 통합 3개, 누락·수정 관리 파일 0 |
| SC-004 | `specify workflow resolve speckit` | 0 | `converge: project:project-converge` |
| SC-005 | `bash .specify/scripts/bash/upstream-sync.sh status` | 0 | pending 0, last processed `f3cf83d1`, 제외·spec·기준선 0. `git log HEAD..upstream/main`도 0개 |
| SC-006 | `git status --short` | 0 | 수정: `.gitignore`, `AGENTS.md`, `eslint.config.ts`. 새 파일: `.specify/`, `speckit-*` 스킬 33개 디렉터리, `CLAUDE.md`, `.github/workflows/workflow-check.yml`, `spec-docs/`, `specs/`. 개인 설정 파일 없음 |
| SC-007 | `npm run lint` | 127 | **미검증.** 개발 호스트에 `node_modules`가 없고 개발 컨테이너도 실행 중이 아니다. `docker compose exec app npm run lint`로 확인해야 한다 |

ledger(`spec-docs/upstream/upstream-unmerged-commits.md`)는 `git check-ignore` 결과 추적 대상이다.

## 에이전트별 설치 상태

`node .specify/scripts/check-agent-setup.mjs` (종료 코드 0): `Agent setup: nothing missing, 1 to check.`

| 에이전트 | spec-kit | Superpowers |
|---|---|---|
| claude | ok, 11/11 스킬 | ok, 7.0.2 |
| codex | ok, 11/11 스킬 | ok, 7.0.1 |
| cursor-agent | ok, 11/11 스킬 | check. 플러그인 파일(7.0.2)은 있다. 새 Agent 대화에서 활성화 여부를 확인해야 한다 |

## 실행하지 않은 검사

- 애플리케이션 품질 게이트(Pint, Prettier, ESLint, Pest, 브라우저 테스트): 개발 호스트에 PHP와 `node_modules`가 없다. 첫 기능의 시작 커밋에서 Docker 컨테이너로 측정해서 실패 기준선으로 기록한다.
- 세 앱에서의 실제 스킬 실행(`docs/11-smoke-test.md`): 각 앱에서 직접 확인해야 한다.

## 판단 기록

- AGENTS.md의 첫 줄이 Boost 태그라서 핸드오프 블록을 문서의 자동 삽입 대신 파일 맨 위에 직접 넣었다.
- agent-context 구간 표지(`SPECKIT START/END`)를 핸드오프 블록 뒤에 미리 두어, 갱신 스크립트가 파일 끝에 덧붙이지 않게 했다.
- 원본 동기화 스킬 2-5절(커밋 직후 검증)을 영역별 명령으로 채우고, 세 에이전트 사본이 같은지 해시로 확인했다.
