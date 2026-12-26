# EKSPERTO project instructions

## System Context and Development Scope

- Read SYSTEM.md before implementing or modifying system functionalities.
- Follow DESIGN_SYSTEM.md for visual consistency.
- Implement only the approved requirements within the current development scope.
- Do not implement succeeding modules prematurely.
- Do not make assumptions about unfinalized requirements.
- Request clarification when requirements are incomplete or conflicting.
- Do not modify system requirements without explicit approval.

## Responsive layout

- Apply the shared responsive typography and spacing to every new or changed screen. On narrow screens, reduce heading sizes, card padding, and button padding. Let content wrap or stack and keep form controls readable and easy to tap.
- Check changed layouts at phone, tablet, and desktop widths, including a 320 px phone. Keep horizontal scrolling local to wide tables or navigation.

## Code Comments

- Keep code comments minimal, concise, and meaningful.
- Do not add comments explaining obvious or self-explanatory code.
- Use descriptive variable, function, and class names instead of unnecessary comments.
- Add comments only when explaining complex logic, important business rules, security considerations, or non-obvious implementation decisions.
- Avoid decorative comment separators, redundant documentation, and excessive inline comments.
- Preserve existing meaningful comments.
- Prioritize clean, readable, and self-documenting code.

## Secure coding

Apply secure coding practices to every new or modified code path. Use Laravel’s built-in security controls where applicable.

- Validate untrusted input on the server. Enforce authorization for each protected action and resource, including ownership checks where needed.
- Use parameterized queries and context-appropriate output escaping. Keep CSRF protection enabled for state-changing browser requests that use session cookies.
- Use framework password hashing and session management. Keep credentials, tokens, and sensitive personal data out of source control, logs, and error responses.
- Grant only the permissions each operation needs. When changing access controls, verify that authorized requests succeed and unauthorized requests are denied.

## Project progress

Update [PROGRESS.md](PROGRESS.md) in the same task as each project change. Use a dated, searchable heading with the feature, route, or component name. Keep the newest entry first. Record what changed, the relevant files, what was verified, and any unfinished work. Preserve earlier entries when behavior changes.
