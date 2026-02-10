# Bridge Builder Data Contract

This document defines the JSON schema used by Bridge Builder to represent page components.

## Component Schema

Each component in the tree follows this structure:

```json
{
  "id": "uuid-unique-identifier",
  "type": "ComponentType",
  "props": {
    "tagName": "section",
    "width": "full",
    "content": "Optional text content"
  },
  "styles": {
    "desktop": {
      "padding": "80px",
      "backgroundColor": "#ffffff",
      "fontSize": "16px"
    },
    "mobile": {
      "padding": "20px",
      "fontSize": "14px"
    }
  },
  "children": []
}
```

## Field Definitions

### `id` (string, required)
- Unique identifier for the component
- Generated using UUID v4
- Used for DOM element IDs and CSS selectors

### `type` (string, required)
- Component type identifier
- Examples: `"Section"`, `"Column"`, `"Text"`, `"Image"`, `"Button"`
- Determines how the component is rendered

### `props` (object, optional)
- Component-specific properties
- HTML attributes and content
- Common props:
  - `tagName`: HTML tag (e.g., `"div"`, `"section"`, `"article"`)
  - `content`: Text or HTML content
  - `src`: Image source URL
  - `alt`: Image alt text
  - `href`: Link URL
  - `target`: Link target (`"_blank"`, `"_self"`)

### `styles` (object, optional)
- CSS styles organized by breakpoint
- Supports `desktop` and `mobile` breakpoints
- Property names use camelCase (e.g., `backgroundColor`, `fontSize`)
- Values are CSS strings (e.g., `"80px"`, `"#ffffff"`, `"1.5rem"`)

#### Supported Style Properties
- **Spacing**: `padding`, `margin`, `gap`
- **Colors**: `backgroundColor`, `color`, `borderColor`
- **Typography**: `fontSize`, `fontWeight`, `lineHeight`, `fontFamily`
- **Layout**: `width`, `height`, `display`, `flexDirection`, `alignItems`, `justifyContent`
- **Borders**: `border`, `borderRadius`, `borderWidth`
- **Effects**: `opacity`, `boxShadow`, `transform`

### `children` (array, required)
- Array of child components following the same schema
- Empty array if no children
- Enables recursive tree structure

## Example: Complete Page Structure

```json
{
  "id": "page-root",
  "type": "Page",
  "props": {},
  "styles": {},
  "children": [
    {
      "id": "section-hero",
      "type": "Section",
      "props": {
        "tagName": "section"
      },
      "styles": {
        "desktop": {
          "padding": "80px 20px",
          "backgroundColor": "#f8f9fa"
        },
        "mobile": {
          "padding": "40px 16px"
        }
      },
      "children": [
        {
          "id": "text-heading",
          "type": "Text",
          "props": {
            "tagName": "h1",
            "content": "Welcome to Bridge Builder"
          },
          "styles": {
            "desktop": {
              "fontSize": "48px",
              "fontWeight": "700",
              "color": "#1a1a1a"
            },
            "mobile": {
              "fontSize": "32px"
            }
          },
          "children": []
        },
        {
          "id": "text-subtitle",
          "type": "Text",
          "props": {
            "tagName": "p",
            "content": "Build amazing pages with React and WordPress"
          },
          "styles": {
            "desktop": {
              "fontSize": "18px",
              "color": "#6c757d"
            }
          },
          "children": []
        }
      ]
    }
  ]
}
```

## Data Storage

- Stored in WordPress `post_meta` as `_builder_json`
- Serialized as JSON string
- Retrieved and parsed when loading the builder

## Validation Rules

1. Every component **must** have an `id`, `type`, and `children`
2. `id` values **must** be unique across the entire tree
3. `children` **must** be an array (empty if no children)
4. `type` **must** match a registered component type
5. Style properties **should** use valid CSS values
6. Circular references are **not allowed**

## Future Extensions

- **Animations**: Add `animations` object for CSS animations
- **Breakpoints**: Add `tablet` breakpoint support
- **States**: Add `:hover`, `:focus` style variants
- **Classes**: Add `classNames` array for custom CSS classes
