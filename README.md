# VOX ISP Website - Tailwind CSS Version

A modern, polished Internet Service Provider website built with **Tailwind CSS**, featuring smooth animations, excellent mobile responsiveness, and a professional design with black, white, and blue branding.

## Features

### Design
- **Tailwind CSS** utility-first framework for a polished, modern UI
- Clean black, white, and blue color scheme
- Fully responsive with mobile-first approach
- Swiper.js carousel for hero slider
- AOS (Animate On Scroll) for smooth entrance animations
- Glassmorphism effects on cards
- Gradient buttons and hover effects

### Sections
1. **Sticky Navigation** - Fixed black navbar, always visible
2. **Hero Slider** - Full-screen Swiper carousel with 3 slides
3. **Features Grid** - Uncapped, Unshaped, Unthrottled, No Thresholds
4. **Internet Packages** - Tabbed interface with provider packages (Vumatel featured)
5. **Why Choose Us** - Benefits showcase with icons
6. **CTA Banner** - Eye-catching call-to-action section
7. **Footer** - Comprehensive footer with contact form and links

### Technologies Used
- **HTML5**
- **Tailwind CSS 3.x** (via CDN)
- **Swiper.js 11** - Modern touch slider
- **AOS Library** - Scroll animations
- **Google Fonts** - Poppins font family
- **Vanilla JavaScript** - For interactions

### Key Improvements Over Bootstrap Version
✅ Better mobile responsiveness (mobile-first)
✅ Smaller bundle size (utility-first CSS)
✅ More polished UI with modern design patterns
✅ Smoother animations and transitions
✅ Better hover states and micro-interactions
✅ No horizontal overflow issues
✅ Sticky black navbar on all devices
✅ Optimized touch targets for mobile

### Color Palette
```
Primary Blue: #0066cc
Dark Blue: #004999
Light Blue: #3399ff
Black: #000000
Gray 900: #1a1a1a
White: #ffffff
```

## File Structure
```
tech5/
├── index.html              # Main Tailwind HTML file
├── script-tailwind.js      # JavaScript for interactions
├── index.php              # Old Bootstrap version
├── style.css              # Old Bootstrap CSS
├── script.js              # Old Bootstrap JS
└── README.md              # This file
```

## Setup & Usage

1. Open `index.html` in a web browser
2. No build process required - all dependencies via CDN
3. Works offline after first load (CDN caching)

## Mobile Optimizations

### Tailwind's Mobile-First Approach
- Base styles target mobile devices
- `md:` prefix for tablets (768px+)
- `lg:` prefix for desktops (1024px+)
- Touch-friendly UI elements (minimum 44px tap targets)

### Specific Mobile Features
- Sticky black navbar (no transparency issues)
- Properly stacked hero content
- 2-column grid for provider cards
- Full-width buttons on mobile
- Optimized typography scaling
- No horizontal overflow
- Fast, smooth animations

## Customization

### Update Logo
Replace the logo URL in `index.html`:
```html
<img src="YOUR_LOGO_URL" alt="VOX Logo">
```

### Change Colors
Edit the Tailwind config in `index.html` `<head>`:
```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0066cc',
                    dark: '#004999',
                    light: '#3399ff',
                }
            }
        }
    }
}
```

### Add More Packages
Copy a package card and modify the content in the provider sections.

### Update Contact Info
Edit footer contact details in the footer section.

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance
- Tailwind CSS JIT (Just-In-Time) compilation
- Optimized images from Pexels CDN
- Lazy loading enabled
- Smooth 60fps animations
- Fast page load times

## Dependencies (All via CDN)
- Tailwind CSS: https://cdn.tailwindcss.com
- Swiper.js: https://cdn.jsdelivr.net/npm/swiper@11
- AOS: https://unpkg.com/aos@2.3.1
- Google Fonts: Poppins

## Swiper Carousel Configuration
- Auto-play every 5 seconds
- Fade effect between slides
- Loop enabled
- Clickable pagination dots
- Previous/Next navigation arrows
- Pause on hover

## Future Enhancements
- [ ] Add remaining provider packages (Openserve, Octotel, Frogfoot)
- [ ] Add coverage map section
- [ ] Integrate backend for form submissions
- [ ] Add testimonials slider
- [ ] Add live chat widget
- [ ] Add speed test tool
- [ ] Dark mode toggle

## Images Used
All images from Pexels.com (royalty-free):
- Diverse people using internet in various settings
- Bright, natural lighting
- Represents South African demographics

## Credits
- Design inspiration: tech5.co.za
- Images: Pexels.com
- Framework: Tailwind CSS
- Slider: Swiper.js
- Animations: AOS
- Fonts: Google Fonts (Poppins)

---

**Built with Tailwind CSS for a modern, polished, mobile-first experience.**
# isp-template
