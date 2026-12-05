# Delivery calculator embed package

This folder is self-contained. Copy the entire `delivery-calculator-embed` folder into your system's publicly served files. Keep `index.html` and the `assets` folder together. It has no PHP, build step, external packages, or network dependencies.

Add the iframe snippet below to the page where the calculator should appear. Change `src` to the URL where you copied this folder:

```html
<iframe
    src="/delivery-calculator-embed/index.html"
    title="Delivery cost calculator"
    loading="lazy"
    referrerpolicy="no-referrer"
    sandbox="allow-scripts"
    style="display: block; width: 100%; max-width: 760px; height: 900px; border: 0"
></iframe>
```

The sandbox allows the calculator's JavaScript but does not grant it access to the host page's origin or cookies, or allow form submissions. The host page can change the iframe height to fit its layout.
