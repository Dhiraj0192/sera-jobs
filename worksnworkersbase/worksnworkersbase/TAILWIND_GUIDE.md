# Tailwind CSS Setup Guide

## What's Been Configured

1. **Tailwind CSS v3.4.0** installed with Laravel Mix
2. **Configuration files** created:
   - `tailwind.config.js` - Tailwind configuration
   - `postcss.config.js` - PostCSS configuration
   - `resources/css/app.css` - Main Tailwind CSS file

3. **Webpack Mix** updated to process Tailwind CSS
4. **Main layout** updated to include Tailwind CSS
5. **Header redesigned** with Tailwind classes

## How to Build Assets

Run this command to compile your assets:
```bash
npm run dev
```

Or double-click the `build-assets.bat` file.

## Using Tailwind CSS

### Basic Classes

**Layout:**
- `container` - Responsive container
- `max-w-7xl mx-auto` - Max width with center alignment
- `flex items-center justify-between` - Flexbox utilities
- `grid grid-cols-3 gap-4` - CSS Grid

**Spacing:**
- `p-4` - Padding 1rem
- `m-4` - Margin 1rem
- `px-6 py-4` - Horizontal/vertical padding
- `space-x-4` - Space between children

**Colors:**
- `bg-blue-600` - Background color
- `text-white` - Text color
- `border-gray-300` - Border color
- `hover:bg-blue-700` - Hover states

**Typography:**
- `text-lg font-semibold` - Font size and weight
- `text-center` - Text alignment
- `leading-relaxed` - Line height

### Custom Components (Already Defined)

**Buttons:**
```html
<a href="#" class="btn btn-primary">Primary Button</a>
<a href="#" class="btn btn-secondary">Secondary Button</a>
<a href="#" class="btn btn-outline">Outline Button</a>
```

**Cards:**
```html
<div class="card">
    <div class="card-header">
        <h3>Card Title</h3>
    </div>
    <div class="card-body">
        <p>Card content goes here.</p>
    </div>
</div>
```

**Forms:**
```html
<label class="form-label">Email</label>
<input type="email" class="form-input" placeholder="Enter email">
```

### Responsive Design

Tailwind uses mobile-first breakpoints:
- `sm:` - 576px and up
- `md:` - 768px and up
- `lg:` - 992px and up
- `xl:` - 1200px and up

Example:
```html
<div class="text-sm md:text-base lg:text-lg">
    Responsive text size
</div>
```

### Color Palette

Custom colors defined in `tailwind.config.js`:
- `primary-*` - Blue shades (50-900)
- `secondary-*` - Gray shades (50-900)
- `success-*` - Green shades (50-900)
- `warning-*` - Yellow shades (50-900)
- `danger-*` - Red shades (50-900)

### Utility Classes

**Custom utilities:**
- `text-gradient` - Gradient text effect
- `bg-gradient-primary` - Primary gradient background
- `shadow-glow` - Glowing shadow effect

## Examples in Your Project

1. **Header** - Uses Tailwind for layout and styling
2. **Navigation** - Responsive navigation with hover effects
3. **Hero Section** - Gradient background and responsive text
4. **Buttons** - Custom button components with hover states

## Next Steps

1. Run `npm run dev` to compile assets
2. View your site to see Tailwind CSS in action
3. Start replacing existing CSS classes with Tailwind utilities
4. Use the custom components for consistent styling

## Resources

- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Tailwind CSS Cheat Sheet](https://tailwindcomponents.com/cheatsheet/)
- [Tailwind UI Components](https://tailwindui.com/)