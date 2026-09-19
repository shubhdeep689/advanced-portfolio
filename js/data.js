/**
 * Shubhdeep - Personal Portfolio Data
 * Centralized data configuration for easy customization.
 */

const PORTFOLIO_DATA = {
  profile: {
    name: "Shubhdeep",
    title: "Python & Django Developer",
    subtitle: "Building robust, scalable & practical web applications with high-performance backends and modern interfaces.",
    availability: "Available for freelance & full-time roles",
    experienceYears: "2+",
    location: "Punjab, India",
    email: "shubhdeep.dev@example.com",
    github: window.PORTFOLIO_SOCIALS?.github?.url || "",
    linkedin: window.PORTFOLIO_SOCIALS?.linkedin?.url || "",
    resumeUrl: "#contact", // or link to PDF
    roles: [
      "Python Developer",
      "Django Specialist",
      "Backend Engineer",
      "Full-Stack Web Builder",
      "Database & API Architect"
    ]
  },

  stats: [
    { label: "Completed Projects", value: 15, suffix: "+", icon: "folder-git-2" },
    { label: "Core Technologies", value: 12, suffix: "+", icon: "cpu" },
    { label: "Clean Code & Tests", value: 99, suffix: "%", icon: "shield-check" },
    { label: "Client & Peer Satisfaction", value: 100, suffix: "%", icon: "heart-handshake" }
  ],

  about: {
    heading: "Bridging solid backend logic with elegant frontend experiences.",
    bio: [
      "I am a passionate Python and Django developer dedicated to creating scalable, maintainable, and high-performance web solutions. I specialize in designing clean MVC/MVT architectures, developing secure RESTful APIs, and modeling efficient relational databases in MySQL and PostgreSQL.",
      "Beyond backend engineering, I focus on crafting interactive, responsive, and aesthetically advanced user interfaces. From intelligent management portals to IoT tracking systems, I build software that solves tangible real-world problems."
    ],
    highlights: [
      {
        title: "Clean MVT Architecture",
        desc: "Strict adherence to Django best practices, clean models, reusable apps, and scalable querysets.",
        icon: "layers"
      },
      {
        title: "Optimized Relational Schemas",
        desc: "Designing normalized MySQL & PostgreSQL databases with efficient indexes, constraints, and migrations.",
        icon: "database"
      },
      {
        title: "Modern Interactive UI",
        desc: "Combining Tailwind CSS, glassmorphic gradients, and fluid JavaScript micro-interactions.",
        icon: "palette"
      },
      {
        title: "API-First Engineering",
        desc: "Developing and documenting REST APIs using Django REST Framework with JWT authentication.",
        icon: "plug-zap"
      }
    ]
  },

  skills: {
    categories: [
      { id: "all", label: "All Skills" },
      { id: "backend", label: "Backend & Core" },
      { id: "database", label: "Databases & ORM" },
      { id: "frontend", label: "Frontend & UI" },
      { id: "tools", label: "DevOps & Tools" }
    ],
    items: [
      // Backend
      { name: "Python", category: "backend", level: 92, icon: "code-2", highlight: true },
      { name: "Django", category: "backend", level: 90, icon: "server", highlight: true },
      { name: "Django REST Framework", category: "backend", level: 85, icon: "network", highlight: true },
      { name: "RESTful APIs", category: "backend", level: 88, icon: "plug", highlight: false },
      { name: "Celery & Async", category: "backend", level: 75, icon: "zap", highlight: false },
      { name: "Authentication & RBAC", category: "backend", level: 88, icon: "lock", highlight: false },

      // Database
      { name: "MySQL", category: "database", level: 88, icon: "database", highlight: true },
      { name: "PostgreSQL", category: "database", level: 82, icon: "hard-drive", highlight: true },
      { name: "SQLite", category: "database", level: 90, icon: "file-code", highlight: false },
      { name: "Django ORM", category: "database", level: 92, icon: "git-merge", highlight: true },
      { name: "Redis Caching", category: "database", level: 76, icon: "gauge", highlight: false },

      // Frontend
      { name: "HTML5 & Semantic Markup", category: "frontend", level: 95, icon: "code", highlight: false },
      { name: "CSS3 & Modern Gradients", category: "frontend", level: 90, icon: "paint-brush", highlight: true },
      { name: "Tailwind CSS", category: "frontend", level: 88, icon: "sparkles", highlight: true },
      { name: "JavaScript (ES6+)", category: "frontend", level: 82, icon: "terminal", highlight: true },
      { name: "Bootstrap 5", category: "frontend", level: 90, icon: "layout", highlight: false },

      // Tools
      { name: "Git & GitHub", category: "tools", level: 88, icon: "git-branch", highlight: true },
      { name: "Docker Basics", category: "tools", level: 72, icon: "container", highlight: false },
      { name: "Linux / Bash", category: "tools", level: 80, icon: "terminal-square", highlight: false },
      { name: "Postman", category: "tools", level: 85, icon: "send", highlight: false },
      { name: "Nginx & Gunicorn", category: "tools", level: 75, icon: "globe", highlight: false }
    ],
    marquee: [
      "Python", "Django", "Django REST Framework", "MySQL", "PostgreSQL",
      "Tailwind CSS", "JavaScript ES6+", "Redis", "Git", "Docker",
      "Bootstrap 5", "HTML5/CSS3", "Linux", "REST APIs", "Celery"
    ]
  },

  projects: [
    {
      id: "library-management",
      title: "Library Management System",
      subtitle: "Enterprise Book Inventory & Lending Platform",
      category: "Full-Stack Django",
      tag: "Featured System",
      gradient: "from-blue-600 via-indigo-600 to-cyan-500",
      borderGlow: "rgba(59, 130, 246, 0.4)",
      shortDesc: "A complete enterprise library portal featuring role-based access for librarians and students, automated overdue calculation, and dynamic catalog searching.",
      description: "The Library Management System is an end-to-end web platform built to automate daily library operations. It features secure role-based authorization (Superadmin, Librarian, Student), allowing librarians to catalog books, issue barcode-indexed copies, track borrowing lifecycles, and generate audit reports. Students can search inventory, reserve available titles, and view automated overdue fee calculations.",
      techStack: ["Python", "Django", "MySQL", "Bootstrap 5", "JavaScript", "Chart.js"],
      features: [
        "Role-Based Access Control (Admin, Librarian, Student)",
        "Automated overdue fee calculation with grace periods",
        "Book checkout, renewal, and return transaction history",
        "Full-text catalog search with ISBN and category filters",
        "Visual analytics dashboard for most borrowed books and active readers",
        "Printable borrower receipts and PDF export summaries"
      ],
      architecture: "Structured around Django's MVT pattern with customized model managers, transactional atomic operations for book checkout/checkin, and optimized MySQL queries utilizing select_related() to prevent N+1 issues.",
      github: "https://github.com/shubhdeep/library-management-system",
      demo: "https://library-demo.example.com",
      status: "Production Ready"
    },
    {
      id: "notes-web-app",
      title: "Notes Web App",
      subtitle: "Distraction-Free Markdown Workspace",
      category: "Productivity SaaS",
      tag: "Interactive App",
      gradient: "from-purple-600 via-violet-600 to-pink-500",
      borderGlow: "rgba(168, 85, 247, 0.4)",
      shortDesc: "A sleek, responsive markdown note-taking web application with tag filtering, live preview, full-text search indexing, and encrypted storage.",
      description: "Notes Web App provides a clean, clutter-free workspace for developers and writers. Users can create, organize, and format notes using dynamic Markdown syntax with a real-time side-by-side preview. It includes instantaneous AJAX search, color-coded tag categorization, pin-to-top functionality, and user session management.",
      techStack: ["Python", "Django", "PostgreSQL", "Tailwind CSS", "JavaScript (ES6+)", "Marked.js"],
      features: [
        "Live split-screen Markdown editor with syntax highlighting",
        "Fast AJAX-powered instant search and tag filters",
        "Color-coded categories, notebooks, and pin-to-top notes",
        "Archive and trash recovery with permanent delete confirmation",
        "Fully responsive mobile-first UI with dark/light mode toggle",
        "Export notes to Markdown (.md) or PDF files"
      ],
      architecture: "Django backend featuring class-based generic views, decoupled API endpoints for autosave drafts, and PostgreSQL trigram search indices for fast search queries across note bodies.",
      github: "https://github.com/shubhdeep/notes-web-app",
      demo: "https://notes-demo.example.com",
      status: "Active & Maintained"
    },
    {
      id: "aquaflow",
      title: "AquaFlow",
      subtitle: "IoT & Smart Water Management Dashboard",
      category: "Analytics & Monitoring",
      tag: "Smart Dashboard",
      gradient: "from-cyan-600 via-teal-600 to-emerald-500",
      borderGlow: "rgba(20, 184, 166, 0.4)",
      shortDesc: "Real-time telemetry and water distribution monitoring platform tracking flow rates, reservoir levels, and alerting operators to abnormal leaks.",
      description: "AquaFlow is an intelligent monitoring web dashboard engineered for smart water facilities and residential complexes. It ingests simulated telemetry data from water sensors, plots live flow rate graphs, computes hourly consumption patterns, and automatically triggers visual alerts when sensor anomalies or leak thresholds are breached.",
      techStack: ["Python", "Django", "Django REST Framework", "MySQL", "Chart.js", "WebSockets"],
      features: [
        "Real-time sensor telemetry visualization (flow rate, water level, pressure)",
        "Automated threshold alert system for sudden drops and suspected leaks",
        "Daily, weekly, and monthly water consumption aggregations",
        "Interactive facility mapping with node status indicators",
        "REST API endpoints for IoT device data ingestion with API key auth",
        "Exportable CSV reports for facility auditing and conservation targets"
      ],
      architecture: "Built with Django REST Framework providing authenticated endpoints for sensor telemetry. Sensor data is processed through background validation pipelines and aggregated with optimized SQL grouping.",
      github: "https://github.com/shubhdeep/aquaflow-system",
      demo: "https://aquaflow-demo.example.com",
      status: "Prototype Deployed"
    },
    {
      id: "brar-pet-shop",
      title: "Brar Pet Shop",
      subtitle: "E-Commerce & Pet Care Management Portal",
      category: "E-Commerce & Retail",
      tag: "Storefront & Admin",
      gradient: "from-amber-500 via-orange-600 to-rose-600",
      borderGlow: "rgba(249, 115, 22, 0.4)",
      shortDesc: "A full-featured pet supplies e-commerce storefront and adoption portal with catalog search, cart checkout, order tracking, and stock management.",
      description: "Brar Pet Shop is a modern retail web application tailored for pet lovers and boutique pet stores. It combines a vibrant storefront for pet food, grooming accessories, and toys with an adoption inquiry portal. Store managers have an intuitive administrative dashboard to track orders, update inventory levels, and review adoption applications.",
      techStack: ["Python", "Django", "MySQL", "JavaScript", "Bootstrap 5", "Stripe API Mock"],
      features: [
        "Categorized storefront with dynamic price and pet type filtering (Dogs, Cats, Birds)",
        "Interactive shopping cart with session persistence and discount codes",
        "Customer order tracking with real-time status transitions",
        "Pet adoption inquiry pipeline with applicant questionnaires",
        "Admin inventory management with low-stock warning indicators",
        "User reviews, ratings, and customer profile management"
      ],
      architecture: "Normalized MySQL relational model supporting product variants, order items, and user profiles. Implements Django signals for inventory deduction upon successful order placement.",
      github: "https://github.com/shubhdeep/brar-pet-shop",
      demo: "https://brar-petshop-demo.example.com",
      status: "Production Ready"
    }
  ],

  experience: [
    {
      role: "Python & Django Developer",
      organization: "Freelance & Independent Projects",
      period: "2024 - Present",
      location: "Remote",
      badge: "Current",
      gradient: "from-cyan-500 to-blue-600",
      details: [
        "Architecting full-stack web applications using Django, Django REST Framework, and MySQL.",
        "Developing scalable backend APIs, database models, and integrating responsive Tailwind CSS frontends.",
        "Designing custom authentication pipelines, role-based access control, and asynchronous task workflows."
      ]
    },
    {
      role: "Web Development Intern",
      organization: "Software Development Cell",
      period: "2023 - 2024",
      location: "Hybrid",
      badge: "Completed",
      gradient: "from-purple-500 to-indigo-600",
      details: [
        "Collaborated on designing normalized relational database schemas in MySQL and PostgreSQL.",
        "Created modular Django views, custom template tags, and integrated Bootstrap/JavaScript frontends.",
        "Participated in code reviews, Git version control workflows, and unit testing of critical endpoints."
      ]
    },
    {
      role: "Bachelor of Computer Science / Applications",
      organization: "University Academic Program",
      period: "2021 - 2024",
      location: "Punjab, India",
      badge: "Graduated",
      gradient: "from-emerald-500 to-teal-600",
      details: [
        "Core coursework in Data Structures & Algorithms, Object-Oriented Programming, and Database Management Systems.",
        "Led team capstone projects applying software engineering principles and web development frameworks.",
        "Consistently built practical software applications to reinforce theoretical computer science concepts."
      ]
    }
  ],

  testimonials: [
    {
      quote: "Shubhdeep has an exceptional ability to write clean, maintainable Django code. His database schema design for our inventory management saved us weeks of refactoring.",
      author: "Senior Project Lead",
      role: "Software Engineering Team",
      avatar: "SP",
      gradient: "from-blue-500 to-cyan-500"
    },
    {
      quote: "The frontend flair he brought to our Django applications blew us away. The combination of speed, responsive design, and smooth interactions is top notch.",
      author: "Tech Collaborator",
      role: "Full-Stack Engineer",
      avatar: "TC",
      gradient: "from-purple-500 to-pink-500"
    },
    {
      quote: "Hardworking, disciplined, and quick to solve complex backend bugs. Shubhdeep's dedication to quality is evident in every commit.",
      author: "Academic Mentor",
      role: "Department of Computer Science",
      avatar: "AM",
      gradient: "from-emerald-500 to-teal-500"
    }
  ],

  githubActivity: {
    username: "shubhdeep",
    totalContributions: "1,240+",
    currentStreak: "38 days",
    longestStreak: "84 days",
    topLanguages: [
      { name: "Python", percentage: 58, color: "#3b82f6" },
      { name: "JavaScript", percentage: 22, color: "#f59e0b" },
      { name: "HTML/CSS", percentage: 14, color: "#ec4899" },
      { name: "SQL", percentage: 6, color: "#10b981" }
    ]
  },

  commandPaletteActions: [
    { id: "hero", title: "Go to Home / Hero", category: "Navigation", icon: "home", action: "scrollTo('hero')" },
    { id: "interactive-3d", title: "Go to Interactive 3D Scene", category: "Navigation", icon: "box", action: "scrollTo('interactive-3d')" },
    { id: "about", title: "Go to About Me & Bento Grid", category: "Navigation", icon: "user", action: "scrollTo('about')" },
    { id: "skills", title: "Go to Tech Stack & Skills", category: "Navigation", icon: "cpu", action: "scrollTo('skills')" },
    { id: "projects", title: "Go to Featured Projects", category: "Navigation", icon: "folder-git-2", action: "scrollTo('projects')" },
    { id: "experience", title: "Go to Experience & Timeline", category: "Navigation", icon: "briefcase", action: "scrollTo('experience')" },
    { id: "github", title: "Go to GitHub Activity", category: "Navigation", icon: "git-branch", action: "scrollTo('github')" },
    { id: "contact", title: "Go to Contact Form", category: "Navigation", icon: "mail", action: "scrollTo('contact')" },
    { id: "copy-email", title: "Copy Email to Clipboard", category: "Quick Actions", icon: "copy", action: "copyEmail()" },
    { id: "view-github", title: "Open GitHub Profile", category: "Socials", icon: "git-branch", action: "openExternal('github')" },
    { id: "view-linkedin", title: "Open LinkedIn Profile", category: "Socials", icon: "linkedin", action: "openExternal('linkedin')" },
    { id: "toggle-sound", title: "Toggle UI Sound FX", category: "Preferences", icon: "volume-2", action: "toggleSound()" }
  ]
};
