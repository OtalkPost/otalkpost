# 001. spec-workflow 도입 태스크

spec-workflow `docs/03-adopt-standalone.md`와 `docs/04-adopt-fork.md`의 단계를 따른다.

- [x] T001 환경 확인: specify 1.4.5, uv 0.9.28, Node 22, Git 2.54
- [x] T002 작업 트리 정리(`vite.config.ts`를 `main`에 커밋)와 `001-adopt-workflow` 브랜치, 도입 상태 파일 생성 (03-1)
- [x] T003 `.specify/workflow.env` 작성과 Node·bash 읽기 확인 (03-2)
- [x] T004 임시 디렉터리에서 스캐폴딩, preset, agent-context, converge overlay 생성 (03-3)
- [x] T005 스캐폴딩과 `speckit-*` 스킬 가져오기 (03-4)
- [x] T006 검사·도구·테스트 복사 (03-5)
- [x] T007 constitution, 구현 규율, 운영 문서, CI, 핸드오프 블록 렌더링 (03-6)
- [x] T008 AGENTS.md 맨 위에 핸드오프 블록, `CLAUDE.md`에 `@AGENTS.md`, agent-context `context_file` 설정 (03-7)
- [x] T009 `.gitignore` 조각, `.specify/` ESLint 예외와 AGENTS.md 예외 문장 (03-8)
- [x] T010 PROJECT 표지 채우기 (03-9)
- [x] T011 포크 모듈: 동기화 도구, 원본 정책, `speckit-sync` 스킬 세 사본 (04-3)
- [x] T012 시작 상태 판정(A)과 첫 ledger 생성 (04-2, 04-4)
- [x] T013 도입 명세 작성과 agent-context 갱신 (03-10)
- [x] T014 임시 디렉터리 삭제 (03-11)
- [x] T015 모든 통합 합성, 구성 검사와 테스트 (03-12, 04-5)
- [x] T016 `verification.md` 기록
- [x] T017 사용자 확인 뒤 커밋, `main`에 `--ff-only` 반영, 상태 파일 삭제 (03-13)
