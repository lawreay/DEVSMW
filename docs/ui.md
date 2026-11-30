# UI Guidelines

## Product Direction

DEVSMW is a practical directory and administration tool for Malawi's developer community. The interface should feel credible, calm, and deliberately organized. It should not resemble a promotional template.

## Visual Rules

- Use the existing charcoal and forest-green public palette.
- Keep the interface flat. Do not use decorative gradients, glow effects, floating-card animations, or decorative status dots.
- Use consistent card borders, spacing, and a 10px card radius.
- Use clear page headings, short supporting copy, and predictable section spacing.
- Use the system sans-serif stack for interface text. Reserve monospace for technical values where it improves scanning.
- Use sentence case and direct labels. Do not use em dashes in interface copy.
- Use one primary action per section where possible. Secondary actions should be visually quieter.

## Public UI

- Put search near the top of the home and directory pages.
- Profile cards should show name, username, rank where available, location, work, and a short summary.
- Search should cover name, username, work, location, bio, and strengths.
- Profile pages should separate contact details, source links, projects, and skill summaries.
- Missing data should say `Not publicly available`.
- Keep directory cards consistent in content order, spacing, and action placement.

## Admin UI

- Prioritize quick scanning and clear task grouping.
- Each profile row should retain Edit and Refresh GitHub actions.
- Edit forms should keep labels, help text, and validation states obvious.
- Keep visibility and consent/review information visible. These are meaningful privacy controls and must not be hidden when decorative status dots are removed.
- Risky profiles should be set to `draft` or `hidden`.

## Status and Feedback

- Use plain text labels for system and profile states.
- Communicate success, warning, and error through concise text and accessible alert regions.
- Never rely on color or a small dot alone to communicate a state.

## Responsive Layout

- Use four columns for dense profile grids on wide screens when content fits.
- Reduce to two columns on tablet-sized screens and one column on narrow screens.
- Prevent cards and tables from causing horizontal page overflow.
- Keep controls usable at mobile widths.

## Accessibility

- Maintain readable contrast and visible keyboard focus.
- Respect reduced-motion preferences.
- Keep buttons and inputs large enough for touch use.
- Use semantic HTML and real text for profile information.
- Ensure core pages remain usable without JavaScript.
