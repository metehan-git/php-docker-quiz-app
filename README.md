# Quiz App

This project is a simple, containerized web-based quiz application built with Docker, allowing users to answer questions through an interactive interface. The project also includes an admin panel for adding and deleting questions.

## Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Architecture and Code Structure](#architecture-and-code-structure)
- [Setup and Execution](#setup-and-execution)
- [API Endpoints](#api-endpoints)
- [Core Components and Business Logic](#core-components-and-business-logic)
- [Configuration](#configuration)
- [Database Structure](#database-structure)
- [Developer Guide](#developer-guide)
- [License](#license)

## Features

- **Interactive Quiz Interface**: Answer questions in a user-friendly interface.
- **Timer**: Countdown timer for each question.
- **Score Tracking**: Results screen showing the number of correct and incorrect answers after the test.
- **Admin Panel**: Easily add and delete questions via a web interface.
- **Dynamic Question Loading**: Questions are fetched asynchronously from the database.
- **Containerized Structure**: Easy setup and portability thanks to Docker and Docker Compose.

## Technologies Used

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript (ES5 Prototype-based)
- **Database**: MySQL 5.7
- **Web Server**: Apache
- **Containerization**: Docker, Docker Compose
- **Libraries**: Bootstrap (for the admin panel and icons)

## Architecture and Code Structure

### Architectural Approach

The project is developed with a **Monolithic** architectural approach. The Frontend and Backend layers are managed in logically separate files but run under the same project structure. A full MVC (Model-View-Controller) pattern is not implemented.

### Code Style

- **PHP**: A procedural approach has been adopted. `Prepared statements` are used for security.
- **JavaScript**: Instead of the modern `class` structure, ES5 standard `constructor functions` and `prototype`-based object-oriented programming are used.

### Directory Structure

```
.
├── Dockerfile
├── README.md
├── admin.php
├── css/
│   └── style.css
├── database.sql
├── db_connect.php
├── docker-compose.yml
├── get_questions.php
├── index.html
└── js/
    ├── app.js
    ├── quiz.js
    ├── soru.js
    └── ui.js
```

- `css/`: Contains the application's style files.
- `js/`: Contains the frontend JavaScript code.
- `admin.php`: Admin panel for adding/deleting questions.
- `database.sql`: Database schema and initial data.
- `db_connect.php`: Database connection script.
- `docker-compose.yml`: Definition of Docker services.
- `Dockerfile`: Instructions for creating the project's Docker image.
- `get_questions.php`: API endpoint that serves questions in JSON format.
- `index.html`: Main quiz application page.

## Setup and Execution

Follow the steps below to run the project on your local machine.

### Requirements

- [Docker](https://www.docker.com/get-started)
- [Docker Compose](https://docs.docker.com/compose/install/)

### Steps

1.  **Clone or download the project.**

2.  **Start the Docker containers:**
    Run the following command in the project's root directory.
    ```bash
    docker-compose up -d
    ```

3.  **Access the Application:**
    - **Quiz Interface**: `http://localhost`
    - **Admin Panel**: `http://localhost/admin.php`

    > **Important Note:** To start the quiz, you must first add questions from the `admin.php` page.

4.  **Stopping the Application:**
    ```bash
    docker-compose down
    ```

## API Endpoints

- **`GET /get_questions.php`**
  - **Description**: Returns all questions from the database in JSON format.
  - **Sample Response**:
    ```json
    [
        {
            "questionText": "What is the capital of Turkey?",
            "answerOptions": { "a": "Ankara", "b": "Istanbul", "c": "Izmir", "d": "Bursa" },
            "correctAnswer": "a"
        }
    ]
    ```

## Core Components and Business Logic

### Main Modules and Flow

1.  The user opens the `index.html` page and clicks the "Start Quiz" button.
2.  `app.js` fetches the questions from `get_questions.php` using `fetch`.
3.  `Soru` and `Quiz` objects are created with the incoming JSON data.
4.  The interface is updated using `ui.js` and the first question is displayed.
5.  When the user answers, the `optionSelected` function in `app.js` checks the answer.
6.  The results screen is displayed when all questions are finished.
7.  The `admin.php` page allows for adding and deleting questions directly to the database.

### Data Models

- **Database**: `sorular` table (`id`, `soru_metni`, answers, `dogru_cevap`).
- **JavaScript**: `Soru(questionText, answerOptions, correctAnswer)` and `Quiz(questions)` objects manage the data on the client side.

## Configuration

- **`docker-compose.yml`**: Defines the `web` and `db` services, port mappings, volumes, and environment variables for the database (`MYSQL_DATABASE`, etc.).
- **`Dockerfile`**: Based on the `php:apache` image, it installs the `mysqli` PHP extension and copies the project files into the container.
- **`db_connect.php`**: Contains the database connection information. Thanks to the Docker network, `db` is used as the `$servername`.

## Database Structure

The application uses a database named `quiz_db` and a table named `sorular`. The `database.sql` file automatically creates this structure and sample questions when the container is first started.

```sql
CREATE TABLE sorular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    soru_metni TEXT NOT NULL,
    cevap_a VARCHAR(255) NOT NULL,
    cevap_b VARCHAR(255) NOT NULL,
    cevap_c VARCHAR(255) NOT NULL,
    cevap_d VARCHAR(255) NOT NULL,
    dogru_cevap VARCHAR(1) NOT NULL
);
```

## Developer Guide

### Things to Consider When Making Changes

- **Code Standard**: The JavaScript code is in ES5 standard. It is important that new code conforms to this structure.
- **Security**: The use of `prepared statements` is mandatory to prevent SQL injection in database queries.
- **Docker Dependency**: If a server-side dependency like a new PHP extension is added, the `Dockerfile` must be updated.
- **Database Changes**: If the database schema changes, `database.sql` must be updated and the containers must be rebuilt (`docker-compose down && docker-compose up -d --build`).

### Flexible Parts

- The interface (`index.html`, `css/style.css`) can be completely changed.
- The quiz logic (`js` files) can be developed by adding new features.
- The admin panel (`admin.php`) can be made more user-friendly and functional.

## License

This project is licensed under the [MIT License](https://opensource.org/licenses/MIT).