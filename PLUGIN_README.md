# Infinity Glass Analytics - WordPress Plugin

A premium analytics dashboard plugin with stunning Glassmorphism UI design, supporting Looker Studio and Microsoft Clarity integrations.

## Features

✨ **Modern Glassmorphism Design** - Beautiful glass-effect UI with customizable transparency, blur, and tint  
🎨 **Full Customization** - Control every visual aspect through an intuitive admin panel  
🚀 **Performance Optimized** - Lazy loading for iframes to prevent page lag  
🔒 **Security First** - Proper iframe sandboxing to prevent connection issues  
📱 **Fully Responsive** - Works perfectly on all devices  
🌐 **RTL Support** - Built-in support for Persian/Arabic with Vazir font  
⚡ **Extreme Optionality** - Every setting is customizable, nothing is hardcoded  

## Installation

1. Download `infinity-glass-analytics.php`
2. Upload to your WordPress site's `wp-content/plugins/` directory
3. Activate the plugin through the WordPress admin 'Plugins' menu
4. Configure settings in 'Glass Analytics' menu

## Configuration

### Tab A: Data Sources
Configure your analytics dashboard URLs:

- **لینک امبد گزارش جامع / Looker Studio**: Your Google Looker Studio embed URL
- **General Tab Label**: Custom label for the general report tab (Default: "گزارش جامع")
- **لینک لایو / Microsoft Clarity**: Your Microsoft Clarity embed URL
- **Live Tab Label**: Custom label for the live monitoring tab (Default: "رصد زنده")
- **Fallback Mode**: Show alternative button if iframe is blocked

### Tab B: Glass Physics (Visuals)
Customize the glassmorphism effect:

- **Glass Opacity**: Adjust transparency (0.1 to 1.0)
- **Glass Blur**: Control backdrop blur effect (0px to 40px)
- **Glass Tint**: Choose glass color (Light: #ffffff, Dark: #000000)
- **Border Radius**: Set corner roundness (0px to 50px)

### Tab C: Dimensions
Set dashboard size:

- **Dashboard Height**: e.g., "85vh", "800px", "100%" (Default: "85vh")
- **Dashboard Width**: e.g., "100%", "1200px", "90vw" (Default: "100%")

## Usage

Simply add the shortcode to any page or post:

```
[infinity_glass]
```

### Example Usage

1. Create a new page called "Analytics Dashboard"
2. Add the shortcode `[infinity_glass]` to the page content
3. Publish the page
4. Visit the page to see your beautiful analytics dashboard

## Features in Detail

### Lazy Loading
The Live iframe won't load until the user clicks the Live tab, preventing unnecessary resource consumption and improving page load times.

### Tab Switching
Modern pill-shaped toggle buttons allow seamless switching between General and Live analytics views.

### Fullscreen Mode
Click the "تمام صفحه" (Fullscreen) button in the header to expand the dashboard to full screen for an immersive analytics experience.

### Iframe Sandbox
Uses proper sandbox attributes to prevent "Refused to Connect" errors:
- `allow-scripts`: Enable JavaScript
- `allow-same-origin`: Allow same-origin access
- `allow-popups`: Enable popups
- `allow-forms`: Allow form submission
- `allow-popups-to-escape-sandbox`: Allow unrestricted popups

### Fallback Mode
When enabled, displays an alternative "Open in New Window" button if the iframe fails to load, ensuring users always have access to the analytics.

## Browser Compatibility

- ✅ Chrome/Edge 76+
- ✅ Firefox 103+
- ✅ Safari 14+
- ✅ Opera 63+

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher

## Support

For issues, feature requests, or contributions, please visit:
https://github.com/mhmdhosn821/ZagrosPro_analysis_dashboard

## License

GPL v2 or later - https://www.gnu.org/licenses/gpl-2.0.html

## Credits

Developed with ❤️ by ZagrosPro  
Font: Vazir by @rastikerdar
