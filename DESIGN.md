# DEVSMW Design System

## Product

DEVSMW is a Malawi developer directory with a small administration workspace. The design should support discovery, profile review, and routine administration. It should prioritize information clarity over decoration.

## Visual Character

Use a restrained, practical interface. Avoid visual patterns commonly associated with generic generated templates: decorative gradients, glow, excessive shadows, floating cards, unnecessary animation, and status dots.

## Color Tokens

### Public pages

| Token | Value | Use |
|---|---|---|
| Canvas | `#0D1210` | Page background |
| Surface | `#161E1A` | Cards and panels |
| Raised surface | `#131A17` | Inputs and nested surfaces |
| Text | `#E9EFE9` | Primary text |
| Muted text | `#8FA199` | Supporting text |
| Border | `#24322C` | Dividers and card outlines |
| Primary accent | `#2FBF71` | Primary actions and links |
| Secondary accent | `#F2C14E` | Ranking and occasional emphasis |

### Shared neutral baseline

| Token | Value | Use |
|---|---|---|
| Light canvas | `#E9F0F5` | Existing administration and recovery surfaces |
| Light surface | `#FFFFFF` | Form panels |
| Dark text | `#17212B` | Primary text on light surfaces |
| Muted text | `#556570` | Supporting text |
| Border | `#D7E0EA` | Outlines and dividers |

Do not introduce additional accent colors without a product reason. Purple is not part of the DEVSMW palette.

## Typography

- Interface and body text: system sans-serif stack.
- Technical identifiers and compact data: system monospace stack where useful.
- Use a clear hierarchy with restrained heading sizes and readable line lengths.
- Prefer sentence case and concise, factual interface copy.

## Layout and Components

- Main content width: approximately 1180px for public pages.
- Use a 4px spacing base, with common steps of 8, 12, 16, 24, and 32px.
- Standard card radius: 10px.
- Standard card border: 1px solid the active border token.
- Avoid decorative card shadows.
- Keep section headings, descriptions, and actions aligned consistently.
- Profile cards use a consistent content order and action placement.
- Use responsive grids: four columns on wide screens, two on medium screens, and one on narrow screens.

## Status and Motion

- Do not use decorative status dots.
- Render meaningful states as text, including consent, visibility, synchronization, and email configuration states.
- Never remove privacy or operational information merely to remove a visual indicator.
- Keep motion limited to useful interaction feedback.
- Respect `prefers-reduced-motion`.

## Content

- Do not use em dashes in interface copy.
- Prefer direct labels and concrete actions.
- Do not make inferred profile information sound verified.
- Use `Not publicly available` for missing public profile data.

## Change Policy

Update this document when a durable visual decision changes. Implement shared styling in `assets/app.css` rather than duplicating page-specific styles. Review the home page, directory, profile, and administration surfaces before declaring a visual-system change complete.
