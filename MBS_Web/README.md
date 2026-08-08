# 🎬 CineMax - Netflix-Style Movie Booking System

A premium, modern movie ticket booking website with a **Netflix-inspired dark theme** and smooth animations. Built with HTML, CSS, and vanilla JavaScript.

![CineMax](https://img.shields.io/badge/CineMax-Movie%20Booking-e50914?style=for-the-badge&logo=film)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

## ✨ Features

### Currently Completed Features

#### 🏠 Home Page
- **Hero Section** with featured movie banner and dynamic gradient overlay
- **Quick Booking Bar** for fast movie search and ticket purchase
- **Now Showing** section with movie grid and interactive cards
- **Coming Soon** section with horizontal movie cards
- **Browse by Genre** with 8 category cards
- **Why Choose CineMax?** features section
- Fully responsive design with mobile menu

#### 🎥 Movies Listing Page
- Advanced **filter and search** functionality
- Filter by genre, language, status (Now Showing/Coming Soon), and sort options
- Grid/List view toggle
- Movie cards with ratings, genres, and quick actions
- Pagination for easy navigation
- "Filling Fast" and "Sold Out" badges
- Smooth hover animations

#### 📄 Movie Details Page
- **Hero header** with large movie poster and backdrop
- Movie ratings, metadata, and detailed description
- **Watch Trailer** button with modal popup
- **Quick Info** section (Formats, Languages, Ratings, Theatres)
- **Select Date & Showtime** with interactive date selector
- Multiple theatre listings with available time slots
- **Cast & Crew** section with profile cards
- **User Reviews** with rating system
- **Similar Movies** recommendations
- Fully functional sharing and favorite buttons

#### 🪑 Seat Selection Page
- **Interactive seat map** with 8 rows (96 seats total)
- Color-coded seat types:
  - Premium seats (Golden - $25)
  - Standard seats (White - $18/$15)
  - Reserved seats (Gray - unavailable)
- Real-time seat selection and deselection
- **Booking summary** panel with:
  - Selected seats list
  - Price breakdown (Seats + Booking Fee + Tax)
  - Promo code application
  - Total amount calculation
- **10-minute timer** for seat reservation
- Clear selection functionality
- Responsive seat layout for mobile devices

#### 💳 Booking & Payment Page
- **Progress indicator** showing booking stages
- Contact information form
- Multiple **payment methods**:
  - Credit/Debit Card with validation
  - UPI payment
  - Digital Wallets
  - Net Banking
- Card number, expiry date, and CVV formatting
- **Booking summary** with movie poster and details
- Price breakdown with discount support
- **5-minute timer** for payment completion
- Secure payment badge
- Cancellation policy information
- Terms & conditions checkbox

#### ✅ Confirmation Page
- **Success animation** with checkmark
- Unique booking ID generation
- **Digital ticket** with:
  - QR code placeholder
  - Movie poster and details
  - Theatre information
  - Date, time, and seats
  - Barcode for entry
- Download, email, and share ticket options
- Important information checklist
- Action buttons (Back to Home, Book More)

#### 👤 User Profile/Dashboard
- Profile avatar with edit option
- User statistics (Bookings, Points)
- **Sidebar menu**:
  - Profile
  - My Bookings
  - Favorites
  - Notifications
  - Wallet
  - Settings
  - Logout
- **Personal information** display
- **Recent bookings** with:
  - Movie posters
  - Theatre and showtime details
  - Booking status (Confirmed, Completed)
  - Action buttons (View Ticket, Cancel, Rate)
- **Favorite movies** grid with remove option

#### 🔐 Login & Signup Pages
- **Split-screen design** with branding on left
- Login form with:
  - Email and password fields
  - Remember me checkbox
  - Forgot password link
  - Social login (Google, Facebook)
- Signup form with:
  - Full name, email, phone, password
  - Confirm password
  - Terms & conditions checkbox
  - Social signup options
- Password visibility toggle
- Form validation
- Responsive design

#### ℹ️ About Us Page
- Company introduction with image
- **Statistics section**:
  - 5M+ Happy Customers
  - 500+ Partner Theatres
  - 100+ Cities Covered
  - 10M+ Tickets Booked
- **Mission, Vision, Values** cards
- **Why Choose CineMax?** features
- **Team section** with 4 team members
- Social media links

#### 📞 Contact Us Page
- **Contact form** with:
  - Name, email, phone
  - Subject dropdown
  - Message textarea
  - Form validation
- **Contact information** cards:
  - Visit Us (Address)
  - Call Us (Phone & Hours)
  - Email Us (Multiple emails)
  - Business Hours
- **Social media** connect section
- **FAQ accordion** with 6 common questions
- **Google Maps** integration
- Smooth animations

### 🎨 Design Features

#### Netflix-Style Dark Theme
- **Color Palette**:
  - Primary Red: `#e50914`
  - Background Dark: `#0a0a0a`
  - Card Background: `#181818`
  - Text Primary: `#ffffff`
  - Text Secondary: `#b3b3b3`

#### Animations
- Fade in on scroll
- Smooth hover effects
- Card lift animations
- Modal transitions
- Progress indicators
- Loading spinners
- Notification toasts

#### Typography
- **Font**: Inter (Google Fonts)
- Weight range: 300 - 800
- Responsive font sizes
- Proper hierarchy

#### Icons
- Font Awesome 6.4.0
- 100+ icons used throughout
- Consistent styling

## 📁 Project Structure

```
cinemax/
├── index.php                 # Home page
├── movies.php                # Movies listing
├── movie-details.php         # Movie details
├── seat-selection.php        # Seat selection
├── booking.php               # Payment page
├── confirmation.php          # Booking confirmation
├── login.php                 # Login page
├── signup.php                # Signup page
├── profile.php               # User profile
├── about.php                 # About us
├── contact.php               # Contact page
├── css/
│   ├── style.css             # Main styles (17KB)
│   ├── pages.css             # Page-specific styles (27KB)
│   └── additional.css        # Auth, profile, about, contact styles (18KB)
├── js/
│   ├── main.js               # Global JavaScript (9KB)
│   ├── seat-selection.js     # Seat selection logic (7KB)
│   ├── movie-details.js      # Movie details functionality (6KB)
│   ├── booking.js            # Payment processing (8KB)
│   └── contact.js            # Contact form handling (4KB)
└── README.md                  # This file
```

## 🚀 Functional Entry Points

### Main Pages
- **`/` or `/index.php`** - Home page with hero, movies, categories
- **`/movies.php`** - Browse all movies with filters
- **`/movie-details.php`** - View movie details and book tickets
- **`/seat-selection.php`** - Select seats for your show
- **`/booking.php`** - Complete payment
- **`/confirmation.php`** - View booking confirmation

### User Pages
- **`/login.php`** - User login
- **`/signup.php`** - Create account
- **`/profile.php`** - User dashboard and bookings

### Info Pages
- **`/about.php`** - About CineMax
- **`/contact.php`** - Contact form and FAQ

### Key User Flows

#### 1. **Complete Booking Flow**
```
index.php → movies.php → movie-details.php → 
seat-selection.php → booking.php → confirmation.php
```

#### 2. **Quick Booking from Home**
```
index.php (Quick Booking Bar) → seat-selection.php → 
booking.php → confirmation.php
```

#### 3. **User Registration Flow**
```
signup.php → login.php → profile.php
```

## 🎯 Interactive Features

### Seat Selection
- Click seats to select/deselect
- Real-time price calculation
- Promo code support (`FIRST10`, `SAVE20`, `WEEKEND15`)
- 10-minute reservation timer
- Maximum selection tracking

### Payment Processing
- Card validation with Luhn algorithm
- Auto-formatting for card number and expiry
- CVV security
- Multiple payment methods
- 5-minute payment timer
- Demo auto-fill: Press `Ctrl+Q`

### Movie Interactions
- Add to favorites (heart icon)
- Share movie (share icon)
- Watch trailer (modal popup)
- Rate movies
- Write reviews

### Navigation
- Responsive mobile menu
- Sticky navbar with scroll effect
- Smooth scrolling
- Breadcrumb navigation

## 🛠️ Technologies Used

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling, Flexbox, Grid
- **JavaScript (ES6+)** - Vanilla JS, no frameworks
- **Font Awesome** - Icons
- **Google Fonts** - Typography (Inter)

### Features Implemented
- Local Storage for bookings
- Session Storage for temporary data
- Form validation
- Responsive design (Mobile-first)
- Cross-browser compatibility
- SEO-friendly structure
- Accessibility features (ARIA labels, semantic HTML)

## 📱 Responsive Breakpoints

```css
/* Desktop: 1400px+ */
/* Tablet: 768px - 1399px */
/* Mobile: < 768px */
```

- Fully responsive on all devices
- Mobile menu for small screens
- Adjusted layouts for tablets
- Touch-friendly buttons

## 🎨 Color System

```css
--primary-color: #e50914;      /* CineMax Red */
--primary-dark: #b20710;       /* Dark Red */
--bg-dark: #0a0a0a;            /* Deep Black */
--bg-medium: #141414;          /* Medium Black */
--bg-light: #1f1f1f;           /* Light Black */
--bg-card: #181818;            /* Card Background */
--text-primary: #ffffff;        /* White Text */
--text-secondary: #b3b3b3;     /* Gray Text */
--success: #46d369;            /* Green */
--warning: #e87c03;            /* Orange */
```

## ⚙️ Features Not Yet Implemented

### Backend Integration
- User authentication (currently frontend only)
- Database connectivity
- Real API for movies data
- Payment gateway integration
- Email notifications
- SMS confirmations

### Advanced Features
- Real-time seat availability updates
- Video streaming for trailers
- Advanced search with autocomplete
- Movie recommendations AI
- User review moderation
- Loyalty points system
- Multi-language support
- Dark/Light theme toggle
- Print ticket functionality
- Push notifications
- Social media integration

### Admin Panel
- Movie management
- Theatre management
- Booking management
- User management
- Analytics dashboard
- Revenue reports

## 🔮 Recommended Next Steps

### Phase 1: Backend Development
1. Set up Node.js/Express backend
2. Connect to MongoDB/PostgreSQL database
3. Implement JWT authentication
4. Create RESTful APIs for:
   - Movies CRUD
   - Bookings management
   - User management
   - Seat availability

### Phase 2: Payment Integration
1. Integrate Stripe/PayPal
2. Implement secure payment processing
3. Add refund functionality
4. Generate proper invoices

### Phase 3: Enhancement
1. Add real movie database (TMDb API)
2. Implement video player for trailers
3. Add social login (Google, Facebook)
4. Email service (SendGrid, Mailgun)
5. SMS service (Twilio)

### Phase 4: Optimization
1. Add service workers for PWA
2. Implement lazy loading
3. Optimize images (WebP)
4. Add CDN for static assets
5. Performance optimization
6. SEO improvements

## 🐛 Known Issues

1. **Seat Selection**: Selected seats not persisted on page refresh (by design - uses sessionStorage)
2. **Trailer Modal**: Uses YouTube embed placeholder URL
3. **Payment**: No actual payment processing (demo only)
4. **Maps**: Uses Google Maps embed placeholder
5. **Images**: Uses Unsplash placeholder images

## 💡 Usage Tips

### For Testing:
1. **Auto-fill Payment**: Press `Ctrl+Q` on booking page to auto-fill demo card details
2. **Promo Codes**: Try `FIRST10`, `SAVE20`, or `WEEKEND15` on seat selection page
3. **Navigation**: Click hamburger menu on mobile for navigation
4. **Favorites**: Click heart icon on movies to add to favorites
5. **Share**: Click share icon to copy movie link

### For Development:
1. Open with Live Server extension in VS Code
2. Check browser console for debug messages
3. Use browser DevTools to inspect responsive design
4. Test on different screen sizes

## 📄 License

This is a demo project created for educational purposes. Feel free to use it as a template for your own projects.

## 🤝 Contributing

This is a complete frontend template. To extend it:
1. Fork the repository
2. Add backend functionality
3. Integrate real APIs
4. Deploy to production

## 📞 Support

For questions or issues, please check the Contact page in the website or refer to the documentation.

---

**Built with ❤️ by CineMax Team**

**Note**: This is a frontend-only demo. No real bookings or payments are processed. All data is stored locally in the browser.
