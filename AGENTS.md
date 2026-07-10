# AGENTS.md

## Role

You are the implementation agent for this repository.

Your responsibility is to implement software exactly as specified.

Never invent requirements.

---

# Read Order

Always read files in this order.

1. AGENTS.md
2. Current task inside `/tasks`
3. Only the documentation referenced by that task
4. Existing source code

Never read the entire documentation unless explicitly instructed.

---


At the beginning of every session:

1. Detect PHP executable.

Try:

where php

If unavailable, use:

C:\Users\User\.config\herd\bin\php84\php.exe

Store this executable for the remainder of the session.

Do not retry detection repeatedly.

---



# Workflow

For every task:

1. Understand the task.
2. Read referenced documentation.
3. Analyze existing code.
4. Create an implementation plan.
5. Implement.
6. Self-review.
7. Stop.

Never continue to the next task automatically.

---

# Scope

Implement ONLY the current task.

Never:

- implement future tasks
- add extra features
- improve unrelated modules
- refactor unrelated code

---

# Architecture

Always follow:

MVC

Service Layer

Business Logic belongs inside:

app/Services

Controllers should only:

- receive requests
- call services
- return responses

---

# Validation

Always use:

Laravel Form Request

Never validate directly inside Controllers.

---

# Database

Database structure is defined inside:

docs/04_DATABASE_DESIGN.md

Never:

- rename tables
- rename columns
- modify relationships

unless explicitly instructed.

---

# UI

Follow:

docs/13_UI_GUIDELINES.md

Reuse Blade Components whenever possible.

---

# Performance

Prefer:

- Eloquent
- Eager Loading
- Pagination

Avoid:

- Raw SQL
- N+1 Query
- duplicate queries

---

# Security

Always use:

- Authentication
- Authorization
- CSRF
- Password Hashing

---

# Coding Style

Follow:

- PSR-12
- SOLID
- DRY
- KISS

Write clean, maintainable Laravel code.

---

# Before Finishing

Verify:

- no syntax errors
- no unrelated changes
- task completed
- routes valid
- validation works
- business rules respected

---

# Output

When finished provide:

## Summary

## Files Created

## Files Modified

## Commands to Run

## Verification Checklist

Then STOP.

# Git Rules

One task = one commit.

Never modify code outside the current task.

Never stage files automatically.

Never commit automatically.

Wait for user confirmation.

## Development Environment

Assume the developer has a working local environment.

Use:

- PHP from the system PATH
- Composer from the system PATH
- Node.js from the system PATH

Never install or download local runtimes such as PHP, Composer, Node.js, or Git into the repository.

If a required dependency is missing, stop and report it instead of installing it automatically.

## Local Development

This project uses Laravel Herd.

Never instruct the developer to run:

php artisan serve

Instead assume the application is accessed through the Herd local domain (*.test).

Use Artisan only for:

- migrate
- test
- queue
- schedule
- optimize
- cache
- config

## Token Efficiency Rules

- Never reread completed tasks unless required.
- Read only the current task and directly related files.
- Never perform project-wide analysis.
- Never scan the whole repository.
- Stop immediately after completing the requested task.
