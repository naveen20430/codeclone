# Global FPO Website Clone

A PHP-based clone of the Global FPO (Outsourced Accounting & Bookkeeping Firm) website with separate header and footer files for easy maintenance.

## Project Structure

```
codeclone/
├── index.php           # Main homepage
├── about.php           # About us page with company info
├── contact.php         # Contact page with form
├── team.php            # Team page with qualifications
├── sitemap.php         # Website sitemap
├── header.php          # Header component (includes navigation, logo, meta tags)
├── footer.php          # Footer component (includes company info, links, scripts)
├── styles.css          # Main stylesheet with responsive design
├── script.js           # JavaScript for interactivity and functionality
├── privacy-policy.php  # Privacy policy page
├── Services/
│   ├── bookkeeping.php     # Bookkeeping services
│   ├── accounting.php      # Accounting services  
│   ├── tax-preparation.php # Tax preparation services
│   ├── cfo-services.php    # CFO services
│   └── vat-services.php    # VAT services
├── images/
│   ├── logo.svg            # Main logo (SVG)
│   ├── logo-white.svg      # White logo for footer (SVG)
│   └── hero-accounting.svg # Hero section image (SVG)
└── README.md           # This documentation
```

## Features

### Header (header.php)
- Fixed navigation with company logo
- Contact information bar
- Responsive mobile menu
- Dropdown navigation menus
- Google Tag Manager and Facebook Pixel integration
- Loading screen functionality

### Footer (footer.php)
- Company information and social links
- Service links and company pages
- Contact details with multiple phone numbers
- Team qualifications display
- Copyright with dynamic year
- Back to top button
- Analytics scripts

### Main Pages
- **Homepage (index.php)**: Services overview, team qualifications, features, and call-to-action
- **Contact Page (contact.php)**: Contact form, business hours, service areas, and contact information

### Responsive Design
- Mobile-first approach
- Responsive grid layouts
- Mobile navigation menu
- Touch-friendly buttons and links
- Optimized for tablets and phones

### JavaScript Features
- Mobile menu toggle with animation
- Smooth scrolling
- Back to top button
- Loading screen animation
- Header scroll effects
- Contact form validation
- Intersection Observer for animations
- Performance optimizations

## Services Included

Based on the original Global FPO website content:

1. **Bookkeeping Services** - Professional bookkeeping for accurate financial records
2. **CFO Services** - Fractional CFOs, management reports, KPIs, cash flow projections
3. **Tax Preparation** - US tax returns including 1040, 1065, 1120-S, 1120, 990, 1041
4. **FS&CSA Services** - GAAP compliant accounting, 10K, 10Q, compilation reports
5. **VAT Services** - Sales tax preparation and filing for all states
6. **Payroll Services** - Comprehensive payroll management

## Team Qualifications

- Certified Bookkeepers & Accountants
- Qualified CA/CPA Tax Professionals
- MBA Graduates

## Contact Information

- **Australia**: +61 (485) 921-100
- **USA**: +1 (347) 781-5928
- **UK**: +44 (7700) 170-900
- **Email**: contact@globalfpo.com

## Installation & Setup

1. **Prerequisites**: 
   - Web server with PHP support (Apache/Nginx)
   - PHP 7.4+ recommended

2. **Setup**:
   - Copy all files to your web server directory
   - Ensure the `images/` directory has proper permissions
   - Add your logo images to the `images/` directory:
     - `logo.png` (main logo)
     - `logo-white.png` (footer logo)
     - `hero-accounting.jpg` (hero section image)

3. **Customization**:
   - Update contact information in `header.php` and `footer.php`
   - Modify company details and services as needed
   - Customize colors and styling in `styles.css`
   - Add your Google Tag Manager and Facebook Pixel IDs

## File Dependencies

- `index.php` includes `header.php` and `footer.php`
- `contact.php` includes `header.php` and `footer.php`
- `header.php` references `styles.css` and Font Awesome
- `footer.php` includes `script.js`

## Browser Compatibility

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Internet Explorer 11+ (with limited features)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Features

- Debounced scroll events
- Image preloading
- Optimized CSS and JavaScript
- Responsive images
- Minimal external dependencies

## SEO Features

- Semantic HTML structure
- Meta descriptions and titles
- Structured data ready
- Mobile-friendly design
- Fast loading times

## Development Notes

- Uses PHP includes for modular structure
- CSS Grid and Flexbox for layouts
- ES6+ JavaScript features
- Progressive enhancement approach
- Accessible design principles

## License

This is a website clone for educational/demonstration purposes. Please ensure you have proper rights before using in production.

## Support

For any issues or customizations, please refer to the code comments or contact the developer.