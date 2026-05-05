# Pink Cosmetic Theme Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Transform the website into a high-end pink and rose gold cosmetic store aesthetic.

**Architecture:** Centralized theme update via Tailwind configuration in the master layout, combined with CSS variable injections and component-level style refinements.

**Tech Stack:** Laravel, Blade, Tailwind CSS (via CDN configuration).

---

### Task 1: Update Tailwind Configuration and Fonts

**Files:**
- Modify: `resources/views/banhang/layout/master.blade.php`

- [ ] **Step 1: Update Google Fonts and Tailwind Config**

Modify the `<head>` section to include "Playfair Display" and update the `tailwind.config` colors and shadows.

```html
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        primary: '#831843',
                        action: '#db2777',
                        surface: '#fff5f7',
                        text: '#4c0519',
                        border: '#fbcfe8',
                        gold: '#d4af37'
                    }
                },
                fontFamily: {
                    sans: ['"Inter"', 'sans-serif'],
                    serif: ['"Playfair Display"', 'serif'],
                },
                boxShadow: {
                    'pink': '0 10px 15px -3px rgba(219, 39, 119, 0.1), 0 4px 6px -2px rgba(219, 39, 119, 0.05)',
                }
            }
        }
    }
</script>
```

- [ ] **Step 2: Update Global Body Styles**

Update the internal `<style>` block in `master.blade.php`.

```html
<style>
    body { font-family: 'Inter', sans-serif; background-color: #fff5f7; color: #4c0519; }
    h1, h2, h3, h4, h5, h6 { font-family: 'Playfair Display', serif; font-weight: 700; }
    .text-action-gradient { background: linear-gradient(to right, #db2777, #f43f5e); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .btn-premium { 
        background: linear-gradient(135deg, #db2777 0%, #831843 100%);
        border: 1px solid #d4af37;
        box-shadow: 0 4px 15px rgba(219, 39, 119, 0.2);
    }
</style>
```

- [ ] **Step 3: Commit changes**

```bash
git add resources/views/banhang/layout/master.blade.php
git commit -m "style: update tailwind config and fonts for pink cosmetic theme"
```

---

### Task 2: Refine Header and Messenger Bubble

**Files:**
- Modify: `resources/views/banhang/layout/header.blade.php`
- Modify: `resources/views/banhang/layout/master.blade.php` (Messenger section)

- [ ] **Step 1: Update Header colors and borders**

Update the top bar and logo icon in `header.blade.php`.

```html
<!-- Top Bar -->
<div class="bg-brand-primary text-brand-surface py-2 text-xs">
    <!-- ... same structure ... -->
    <i class="fa fa-map-marker-alt text-brand-gold"></i>
    <!-- ... -->
</div>

<!-- Logo Icon -->
<i class="fa-solid fa-wand-sparkles text-brand-action"></i> <!-- Changed from bag-shopping to wand-sparkles for cosmetic feel -->
```

- [ ] **Step 2: Update Messenger Bubble colors**

Modify the messenger button in `master.blade.php` to use pink gradients.

```html
<!-- Messenger Button -->
<a href="..." class="... bg-gradient-to-br from-pink-500 to-rose-700 shadow-pink/40 ...">
    <span class="absolute inset-0 rounded-full bg-pink-500 animate-ping opacity-20 group-hover:hidden"></span>
    <i class="fa-brands fa-facebook-messenger text-3xl"></i>
</a>
```

- [ ] **Step 3: Commit changes**

```bash
git add resources/views/banhang/layout/header.blade.php resources/views/banhang/layout/master.blade.php
git commit -m "style: refine header and messenger bubble colors"
```

---

### Task 3: Soften UI Components (Cards and Buttons)

**Files:**
- Modify: `resources/views/banhang/layout/product_card.blade.php` (if exists, or relevant product card section)
- Modify: `resources/views/banhang/index.blade.php`

- [ ] **Step 1: Update Product Card styling**

Find the product card template and increase border-radius and soften shadows.

```html
<div class="bg-white rounded-2xl shadow-pink hover:shadow-xl transition-all duration-300 border border-brand-border/30 overflow-hidden">
    <!-- Image -->
    <div class="relative overflow-hidden group">
        <!-- ... image ... -->
        <div class="absolute inset-0 bg-brand-primary/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
    <!-- Content -->
    <div class="p-4">
        <h3 class="text-lg font-serif text-brand-primary">...</h3>
        <!-- ... price ... -->
        <button class="w-full mt-4 py-2 bg-brand-action text-white rounded-full font-bold hover:bg-brand-primary transition-colors">
            Thêm vào giỏ
        </button>
    </div>
</div>
```

- [ ] **Step 2: Update Footer border**

Modify `footer.blade.php` to use the pink brand-action color for its top border.

```html
<footer class="bg-brand-primary text-brand-surface pt-16 pb-8 mt-12 border-t-4 border-brand-action">
    <!-- ... -->
</footer>
```

- [ ] **Step 3: Commit and Final Check**

```bash
git add resources/views/banhang/layout/product_card.blade.php resources/views/banhang/layout/footer.blade.php
git commit -m "style: soften UI with rounded corners and pink shadows"
```
