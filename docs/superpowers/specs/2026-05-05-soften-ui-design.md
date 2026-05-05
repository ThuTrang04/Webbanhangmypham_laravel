# Design Spec - Soften UI Components

**Date:** 2026-05-05
**Topic:** UI Softening for Pink Cosmetic Theme

## 1. Objective
Refine the UI of `product_card.blade.php`, `footer.blade.php`, and `index.blade.php` to align with a high-end pink cosmetic store aesthetic. This involves softening corners, updating shadows, and ensuring color consistency (replacing any remaining blues with brand pinks/golds).

## 2. Proposed Changes

### 2.1 `resources/views/banhang/layout/product_card.blade.php`
- **Border Radius:** Increase from `rounded-xl` to `rounded-2xl`.
- **Shadow:** Replace default shadow with `shadow-pink`.
- **Hover Effect:** Soften transition and shadow depth.
- **Button:**
  - Background: `bg-brand-action` (pink/action color).
  - Shape: `rounded-full` for a softer, organic feel.
  - Text: `text-white font-bold`.
  - Hover: `hover:bg-brand-primary`.
- **Sale Badge:** Ensure it matches the theme (already red, but could be adjusted if needed; instruction says "Sale" badge exists, I'll keep it or refine to a softer pink if appropriate, but will stick to primary request first).

### 2.2 `resources/views/banhang/layout/footer.blade.php`
- **Top Border:** Ensure `border-brand-action` is used correctly.
- **Social Icons:** Ensure they use `brand-action` or `brand-gold`.
- **Newsletter Input:** Soften the underline or border if applicable.

### 2.3 `resources/views/banhang/index.blade.php`
- **Pagination:** Update the blue swiper bullet color (`#2563eb`) to a brand pink.
- **Section Dividers:** Ensure they use `brand-border/30` or similar soft colors.
- **Corners:** Check any other buttons or containers for sharp corners.

## 3. Implementation Plan

### Step 1: Product Card Refinement
Update classes in `product_card.blade.php`.

### Step 2: Footer Refinement
Check and update `footer.blade.php` border and icon colors.

### Step 3: Index Page Cleanup
Replace blue colors in styles and check for sharp corners in `index.blade.php`.

## 4. Verification
- Visual inspection of the product cards.
- Check footer styling.
- Ensure swiper bullets are pink, not blue.
