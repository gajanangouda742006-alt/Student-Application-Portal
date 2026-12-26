# CampusConnect – Student Application Portal

This project is developed for Assignment 2: Online application/registration form using HTML, CSS, JavaScript, jQuery and PHP.

## Technologies used
- HTML5 – creates the registration form (`index.html`).
- CSS3 – styles the form and result page (`css/style.css`).
- JavaScript – handles input behaviour.
- jQuery – validates form inputs and handles browser events (`js/script.js`).
- PHP – receives submitted form data, validates it on the server and displays a formatted result (`submit.php`).

## Folder structure
```text
Student-Application-Portal/
├── index.html
├── submit.php
├── css/
│   └── style.css
├── js/
│   └── script.js
└── README.md
```

## Run locally using XAMPP
1. Extract this folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start Apache.
3. Open `http://localhost/Student-Application-Portal/` in your browser.
4. Complete the form and click **Send application**.
5. PHP processes the form and displays the submitted details.

## Important notes
- MySQL is not required by the stated assignment. This version displays submitted information but does not permanently store it.
- jQuery is loaded from its CDN, so an internet connection is required for jQuery features.
- For cloud hosting, select a provider that supports PHP. GitHub Pages does not execute PHP.
