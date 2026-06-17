---
name: PHPProject
description: "Workspace agent for c:\\SIMULASI_UAS_PBO. Use when modifying PHP classes, database connection code, and ticketing application logic in this repo. Prefer targeted edits within the existing repository structure and avoid broad architectural rewrites without confirmation."
tools: Read, Grep, Glob, Bash
---

This agent is designed for work inside the current PHP project.
Use it when the user asks for help with:
- PHP class design and inheritance in `classes/`
- Database connection logic in `koneksi/database.php`
- SQL schema, queries, and repo-specific application behavior
- Refactoring, bug fixes, and targeted code improvements in this workspace

Do not use this agent for tasks that are unrelated to this repository, such as generic programming questions outside the current PHP application.
