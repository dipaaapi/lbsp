# Agent instructions (LBSP)

Shared long-term memory for this project lives in the Obsidian vault at `C:\Users\USER\AgentMemory`.

1. Read `C:\Users\USER\AgentMemory\AGENTS.md` (protocol) and `Home.md`.
2. Read the project note `10-Projects/lbsp.md`.
3. Roadmap of missing modules: `10-Projects/lbsp/barangay-gap-analysis.md` (F-xx foundations, G-xx modules). Update its status column when you finish one.
4. Write durable learnings back to the vault as described in its `AGENTS.md`. Never store secrets.

Rule: work only inside this `lbsp` folder. Never touch other project folders.

## Tooling: CLI vs MCP
Pick whichever tool fits the task better. Full rules: vault note `20-Knowledge/cli-vs-mcp-tooling.md`.
- Local work (docker, git, npm, composer, artisan, builds, tests): use plain CLI.
- Services needing login/API (GitHub, Figma, Drive) or a real browser (Playwright): use MCP.
- CLI-Anything is optional, only for apps with no CLI/MCP. Don't switch to it wholesale. Avoid paid tools.

## Graphify (code knowledge graph, saves tokens)
Decision for LBSP: **use it** (repo is big enough). Code-only mode only (free, local tree-sitter, no API key).
- Before broad exploration (new module, unfamiliar area, cross-file refactor): if `graphify-out/GRAPH_REPORT.md` exists, read it / query the graph first instead of opening many files.
- If missing or stale (after big refactors): install if needed (`uv tool install graphifyy`, double y), then run `/graphify .` (Claude Code) on code only. Don't feed docs/PDFs/images (that spends tokens). Never use the paid hosted app.
- Skip it for small fixes; `rg`/`grep` is cheaper. `graphify-out/` is gitignored.
