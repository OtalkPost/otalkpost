# 001. spec-workflow 도입

## 목적

TryPost를 포크한 Otalkpost 저장소에 spec-workflow v1.5.0(spec-kit + Superpowers 결합 워크플로)을 도입한다.
Claude·Codex·Cursor가 같은 명세 흐름과 구현 규율을 따르게 하고, 원본(trypostit/trypost)의 변경을 커밋 단위로 평가해서 받아 오게 한다.

## 프로젝트 프로필 요약

| 항목 | 값 |
|---|---|
| 유형 | 포크 프로젝트(기본 모듈 + 원본 동기화 모듈) |
| 기본 브랜치 | `main` |
| 에이전트 | `claude codex cursor-agent`, 기본 `claude` |
| 문맥 파일 | `AGENTS.md`. `CLAUDE.md`는 `@AGENTS.md`로 연결한다 |
| 운영 문서 | `spec-docs/workflow.md` (`/docs/`는 원본 `.gitignore`가 무시한다) |
| 원본 | `upstream` 원격의 `main`, mirror `upstream-main` |
| ledger | `spec-docs/upstream/upstream-unmerged-commits.md` |
| 시작 상태 | A. 공통 조상이 원본 최신 커밋 `f3cf83d1`이고, 받지 않은 원본 커밋이 없다. 기준선은 기록하지 않는다 |

## 성공 기준

- **SC-001**: `node .specify/scripts/check-workflow-wiring.mjs`가 `Workflow wiring OK: 3 integrations × … skills (fork)`를 출력한다.
- **SC-002**: `.specify/scripts/tests/`의 테스트 6개가 모두 통과한다.
- **SC-003**: `specify integration status --json`이 세 통합 모두 ok이고 수정·누락 파일이 0개다.
- **SC-004**: `specify workflow resolve speckit`이 converge 단계에 `project:project-converge`를 보여 준다.
- **SC-005**: `upstream-sync.sh status`의 `pending`이 실제 미반영 원본 커밋 수(0)와 같다.
- **SC-006**: `git status`에 도입 대상 파일과, 수정한 원본 소유 파일 표에 적은 파일만 보인다.
- **SC-007**: `npm run lint`가 `.specify/`의 `.mjs` 파일을 검사하지 않는다.

## 범위 밖

- 실패 기준선 측정. 개발 호스트에 PHP가 없으므로 첫 기능의 worktree에서 Docker 컨테이너로 측정한다.
- 리브랜딩(TryPost → Otalkpost) 작업. 별도 기능으로 진행한다.
- constitution 확정. 설치한 원칙은 초안이며, 이후 `speckit-constitution`으로 확정한다.
