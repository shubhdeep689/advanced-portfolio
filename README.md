<<<<<<< HEAD
# Shubhdeep - Personal Portfolio Website

An ultra-modern, high-performance personal developer portfolio built with advanced gradient elements and modern UI micro-interactions inspired by **21st.dev** and **Aceternity UI**.

---

## 🌟 Key Features

1. **Advanced Gradient & Visual Effects**:
   - Dynamic floating ambient mesh glow background (cyan, purple, emerald auras).
   - Mouse-following **Spotlight glow** tracker on the hero section and cards.
   - Animated **Border Beam** rotating conic gradients on key cards.
   - Text gradient clipping with live shimmer light sweeps.
   - High-tech subtle dot and grid background overlays.

2. **21st.dev Interactive Components**:
   - **Hero Section**: Live animated typewriter cycling through developer roles, real-time availability badge, quick social links, and CTAs.
   - **Bento Grid**: Interactive cards displaying Python & Django architecture philosophy, live code syntax block, and scroll-triggered animated number counters.
   - **Tech Stack**: Infinite marquee ticker loop with hover-pause + categorized interactive skill filter tabs with animated proficiency bars.
   - **3D Tilt Project Cards**: Perspective card physics responding to mouse angle with dynamic light glare overlays.
   - **Deep-Dive Project Modal**: Click any project to open an architectural breakdown, key capabilities checklist, and tech stack tags.
   - **Experience & Education Timeline**: Vertical timeline featuring glowing gradient nodes.
   - **GitHub Activity Heatmap**: Visual contribution matrix with language breakdown.
   - **Command Palette (`Ctrl + K` / `⌘K`)**: Fast keyboard-driven navigation, quick action execution (copy email, toggle sound, jump to sections).
   - **Interactive Contact Form & Direct Copy**: Floating inputs, client-side validation, and instant toast feedback.
   - **Web Audio Sound Synthesizer**: Subtle, futuristic UI audio clicks (with mute toggle).

---

## 📁 File Structure

```
c:\ide agent\
├── index.html            # Main HTML5 structure with 3D Spline Scene & Bento Grid
├── server.js             # Zero-dependency local preview server
├── css/
│   └── style.css         # Advanced gradient CSS, animations, bento grid & 3D tilt
├── js/
│   ├── data.js           # Central configuration for projects, skills & timeline
│   └── app.js            # Interactive JavaScript engine
├── components/
│   └── ui/
│       ├── splite.tsx    # React SplineScene component
│       ├── spotlight.tsx # ibelick/spotlight animated cursor component
│       ├── card.tsx      # shadcn Card component
│       └── demo.tsx      # SplineSceneBasic showcase component
├── lib/
│   └── utils.ts          # Tailwind merge & clsx utility helper
└── README.md             # Documentation
```

---

## 🚀 How to Run & Preview

### Option 1: Double-Click or Open Directly in Browser
You can directly open `index.html` in Chrome, Edge, Firefox, or Safari. Everything works immediately!

### Option 2: Run the Built-in Node Preview Server
Open your terminal in `c:\ide agent` and run:
```bash
node server.js
```
Then visit:
```
http://localhost:3000
```

---

## 🛠️ How to Customize Your Content

All data is separated into `js/data.js` so you never have to wrestle with complex HTML:

- **Update Projects**: Open `js/data.js` and edit the `PORTFOLIO_DATA.projects` array (change titles, descriptions, GitHub links, live demo URLs).
- **Update Skills**: Add or remove technologies in `PORTFOLIO_DATA.skills.items`.
- **Update Socials & Email**: Change `PORTFOLIO_DATA.profile.email`, `github`, and `linkedin`.
- **Update Timeline**: Edit the milestones in `PORTFOLIO_DATA.experience`.

---

## 🚢 Free 1-Click Deployment Options

### 1. GitHub Pages
1. Push this folder to a GitHub repository (e.g. `yourusername/portfolio` or `yourusername.github.io`).
2. Go to **Settings** > **Pages**.
3. Under **Branch**, select `main` and `/ (root)`.
4. Your website is live worldwide in under 60 seconds!

### 2. Vercel or Netlify
- Drag-and-drop this folder onto [Vercel](https://vercel.com) or [Netlify](https://netlify.com) for instant global CDN deployment with custom domain support.

### 3. Integrate into Django
If you want to serve this through Django:
- Place `index.html` in your Django app's `templates/` directory.
- Move `css/` and `js/` into your `static/` directory and use `{% static 'css/style.css' %}` and `{% static 'js/app.js' %}`.

=======
# advanced-portfolio
advance portfio with php and my sql
>>>>>>> 12b59c1ebd14ca4e0d90aeb0500118c93638db98
