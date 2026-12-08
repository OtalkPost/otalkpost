# 001. spec-workflow 도입 계획

## 정한 값과 판단

- **포크 모듈을 포함한다.** 원본이 매일 커밋되고 있고, 리브랜딩 뒤에도 보안 수정과 SNS API 변경을 받아 와야 한다.
- **운영 문서는 `spec-docs/workflow.md`에 둔다.** 원본 `.gitignore`가 `/docs/`를 무시한다. ledger도 같은 `spec-docs/` 아래에 있다.
- **문맥 파일은 `AGENTS.md` 하나로 관리한다.** Codex·Cursor는 AGENTS.md를 읽고, Claude는 새 `CLAUDE.md`의 `@AGENTS.md`로 읽는다.
- **핸드오프 블록과 `SPECKIT START/END` 구간은 AGENTS.md 맨 위에 둔다.** AGENTS.md의 첫 줄은 Laravel Boost가 관리하는 `<laravel-boost-guidelines>` 태그이므로,
  문서의 "첫 제목 아래" 규칙을 그대로 적용하면 블록이 Boost 구간 안으로 들어가 `boost:update`에 지워진다.
  agent-context의 기본 동작은 파일 끝에 구간을 덧붙이는데, 원본은 AGENTS.md 끝에 절을 자주 추가하므로 표지를 맨 위에 미리 두었다.
- **`.specify/`의 `.mjs` 도구는 예외로 둔다.** AGENTS.md의 "TypeScript only" 규칙에 예외 문장을 넣고 `eslint.config.ts`의 `ignores`에 `.specify/**`를 넣었다(사용자 결정).
  두 보호 장치는 `WORKFLOW_EXTRA_CHECKS`로 검사한다.
- **커밋 훅·포매터:** 커밋 훅이 없다. Prettier는 `resources/`만, Pint는 PHP 파일만 다루므로 `.specify/`를 건드리지 않는다.
- **보호 경로:** 수정한 원본 파일과 원본이 자주 바꾸는 규칙·로캘·실행 환경을 `UPSTREAM_PROTECTED_PATHS`에 넣었다.
  마이그레이션은 `^database/migrations/`다.
- **도입 전 정리:** 작업 트리의 `vite.config.ts` 변경은 사용자 결정에 따라 `main`에 먼저 커밋했다(`a7c4653f`).

## 고친 기존 파일

| 파일 | 변경 |
|---|---|
| `AGENTS.md` | 맨 위에 핸드오프 블록과 `SPECKIT START/END` 구간, "TypeScript only" 규칙에 `.specify/` 예외 |
| `.gitignore` | spec-workflow 조각 |
| `eslint.config.ts` | `ignores`에 `.specify/**` |

새 파일: `CLAUDE.md`, `.github/workflows/workflow-check.yml`, `.specify/`, `spec-docs/`, `specs/001-adopt-workflow/`,
세 에이전트 디렉터리의 `speckit-*` 스킬.
