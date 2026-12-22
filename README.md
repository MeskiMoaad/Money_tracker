# Money Tracker — Frontend

A small, responsive personal finance dashboard built with HTML, CSS and vanilla JavaScript.

## Run it

Open `index.html` in your browser, or use a local static server:

```bash
python -m http.server 8000
```

Then visit `http://localhost:8000`.

## Features

- Overview with balance, income, expenses and recent activity
- Add, edit, delete and search transactions
- Filter transactions by type and category
- Add and delete categories
- Expense breakdown and summary statistics
- Responsive layout for mobile and desktop
- Demo data saved in browser `localStorage`

## Important: database connection

This project is frontend-only. A browser must not connect directly to PostgreSQL because that would expose database credentials. Real database data needs an existing backend/API endpoint. No backend or database files are changed by this frontend project.

The demo currently starts with sample data based on the Money Tracker project and stores edits in this browser only. When an API is available, the data functions in `js/app.js` can be adapted to call it without changing the visual interface.
