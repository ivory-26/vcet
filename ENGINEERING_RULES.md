# Repository Engineering & Collaboration Rules

## 1. Communication & Style Rules

*   No emojis in code, comments, commit messages, documentation, or pull requests.
*   Use professional technical language in all written communication.
*   Avoid slang, informal tone, or ambiguous descriptions.
*   All comments must describe intent, not obvious syntax behavior.
*   Do not include AI-generated disclaimers inside code.

## 2. API Stability Policy (Strict Rule)

Existing API endpoints must not be modified.

The following cannot be changed without formal approval:
*   Route paths
*   HTTP methods
*   Request body structure
*   Response JSON schema
*   Middleware bindings

If new functionality is required:
*   Create new endpoints.
*   Version APIs if breaking change is unavoidable.

Any change affecting API contracts requires:
*   Documentation update
*   Changelog entry
*   Backward compatibility evaluation

This project enforces API contract integrity.

## 3. Branching Strategy (Mandatory)

*   Never commit directly to `main` or production.
*   Always create a feature branch before development.
*   Branch naming convention:
    *   `feature/<short-description>`
    *   `fix/<short-description>`
    *   `refactor/<short-description>`
    *   `hotfix/<short-description>`
    *   `docs/<short-description>`
    *   Examples: `feature/student-portal`, `fix/login-validation`, `refactor/dashboard-controller`
*   All changes must be submitted through Pull Requests.
*   Pull Requests must include:
    *   Clear description of changes
    *   Files modified
    *   Risk assessment
    *   Testing performed

## 4. Code Quality Standards

*   Follow consistent formatting and linting rules.
*   No duplicated logic.
*   Avoid large controllers; maintain separation of concerns.
*   Use service layers where business logic grows.
*   Keep functions small and single-responsibility.
*   No hardcoded credentials.
*   No commented-out dead code.

## 5. Security Practices

Never expose:
*   API keys
*   Secrets
*   Environment variables

*   Validate all inputs.
*   Sanitize user-provided data.
*   Enforce authentication and authorization checks.
*   Use CSRF protection for forms.
*   Use throttling for sensitive routes.

## 6. Database Rules

*   Never modify production schema without migration files.
*   Every schema change must include:
    *   Migration file
    *   Rollback capability
*   No direct SQL inside controllers.
*   Use ORM or repository pattern consistently.

## 7. Frontend Rules

*   No inline styles.
*   Reusable components must be abstracted.
*   Avoid global state misuse.
*   Maintain accessibility standards:
    *   Proper heading hierarchy
    *   Alt tags for images
    *   Form labels

## 8. AI-Assisted Development Rules

AI-generated code must be reviewed before merging.

AI must not:
*   Modify API contracts
*   Remove security middleware
*   Alter authentication logic

AI changes must be validated for:
*   Performance impact
*   Security risks
*   Code duplication

*   Always manually verify AI-generated migrations.

## 9. Testing Requirements

All new features must include:
*   Unit tests (where applicable)
*   Manual validation steps
*   No Pull Request should reduce test coverage.
*   Fix bugs with test-first approach where possible.

## 10. Documentation Policy

Update documentation when:
*   New feature added
*   API added
*   Schema modified

Maintain:
*   `README.md`
*   API documentation
*   `Changelog`

## 11. Performance Discipline

*   Avoid unnecessary queries (N+1 issues).
*   Use eager loading where appropriate.
*   Optimize image sizes.
*   Do not introduce blocking frontend scripts.

## 12. Professional Conduct

*   Respect code ownership.
*   Avoid destructive rebases without coordination.
*   Review Pull Requests constructively.
*   Collaboration first, ego last.
