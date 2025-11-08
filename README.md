# Basic Product Page

This demo shows a basic e-commerce webpage with some fake items.

## Features

- Server side rendered product list
- Client side cart management via alpine.js
- Optimized images
- SEO optimized tags
- Product items comes from `resources/products.json`
- Widget system for rendering react components
- React.js like button inside the product card

## Routes

- Home page (only a title)
- Product List (main page)
- Contact (only a title)

## React integration

The React integration works by querying for elements with data attribute `data-react-component="COMPONENT_NAME"` and then in the list of components looks for the a component with `COMPONENT_NAME` and renders the react component inside that element.

### Passing props

Passing props is done by the data attribute `data-react-props`
