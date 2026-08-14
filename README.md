# WEB_Project_26-27

## UniBite: A Food-Sharing Platform for Students

UniBite is a web-based food-sharing platform designed for university students.
The platform allows students to offer surplus food to other members of the community, request available portions, coordinate pickups, and build trust through a rating and credit system.

The main goal of UniBite is to reduce food waste while encouraging cooperation and food sharing within the student community.

---

## Overview

Students often prepare or purchase more food than they need, while at the same time other students may be looking for an affordable or convenient meal.

UniBite provides a simple platform where users can:

* Create food offers.
* Specify the number of available portions.
* Add information such as allergens, pickup location, notes, and pickup time.
* Discover nearby food offers through an interactive map.
* Request a portion from another student.
* Accept or cancel food requests.
* Confirm successful food pickup using a confirmation code.
* Rate other users after a completed transaction.
* Earn and spend credits through participation in the platform.

---

## Main Features

### User Accounts

Users can create and manage their profiles, including:

* Name
* Email
* Phone number
* Profile photo
* Credit balance
* User rating

Each new user starts with a predefined number of credits that can be used to claim food portions.

---

### Food Offers

Students can publish food they want to share by providing:

* Offer title
* Number of portions
* Food photo
* Description / notes
* Allergens
* Pickup address
* Pickup location
* Pickup time

Offers can have different states depending on their availability:

* `active`
* `inactive`
* `deleted`

The system automatically updates the availability of offers according to the number of remaining portions and their expiration time.

---

## Interactive Map

Available food offers are displayed on an interactive map using **Leaflet**.

Users can explore nearby food offers and view their:

* Location
* Food description
* Available portions
* Pickup information

Active offers are visually distinguished from unavailable ones.

---

## Food Request Workflow

A food-sharing transaction follows the basic workflow:

**Offer → Request → Acceptance → Pickup → Confirmation → Rating**

### 1. Request

A student requests a portion from an active food offer.

The transaction is initially created with the status:

`open`

### 2. Acceptance

The student who created the food offer can accept the request.

The transaction status changes to:

`pending`

and one available portion is reserved for the requesting user.

### 3. Pickup

During the physical food pickup, a unique **4-digit confirmation code** is used to confirm that the transaction was successfully completed.

After confirmation, the transaction becomes:

`done`

### 4. Rating

After the transaction is completed, the receiver can rate the food provider from **1 to 5 stars**.

Once a rating has been submitted, the transaction status becomes:

`rated`

---

## Credit System

UniBite uses a credit-based system to encourage participation and prevent abuse.

Credits are exchanged when food is successfully shared.

For example:

* The receiver spends a credit when receiving food.
* The food provider earns a credit after completing a transaction.
* Highly rated transactions can reward the provider with an additional credit.

The system also applies penalties in certain cases, such as abandoned or expired accepted transactions.

---

## Rating System

Users can rate each other after completed transactions.

Ratings are used to calculate the overall reputation of each user within the platform.

A user's profile stores:

* Total accumulated rating
* Number of received ratings
* Average user rating

This system helps users evaluate the reliability of other members of the community.

---

## Notifications

UniBite includes an internal notification system.

Users may receive notifications for events such as:

* New food requests
* Accepted requests
* Cancelled transactions
* Completed pickups
* Ratings
* Rating reminders
* Expired transactions

Notifications can be marked as read or unread.

---

## Automatic Database Events

Several operations are automatically handled by scheduled database events.

These include:

### Offer Status Updates

Offers are automatically updated depending on:

* Remaining portions
* Reserved portions
* Offer age
* Availability

Expired offers are automatically removed from the active offer list.

### Expired Transactions

Pending transactions that are not completed within the allowed time period are automatically marked as expired.

### Rating Reminders

Users receive reminders if they have not rated a completed transaction within the expected time period.

---

## Technologies

UniBite is implemented using the following technologies:

### Frontend

* HTML
* CSS
* JavaScript
* Leaflet.js

### Backend

* PHP
* Apache

### Database

* MariaDB / MySQL

### Development Environment

* XAMPP

---

## Database Structure

The application is based on four main entities:

### `users`

Stores registered users, profile information, credits, and rating statistics.

### `offers`

Stores food offers created by users, including availability, location, portions, pickup information, and status.

### `transactions`

Stores the complete lifecycle of food requests and exchanges between users.

### `notifications`

Stores system-generated notifications related to user interactions and transactions.

---

## Transaction States

Transactions can move through several states:

```text
open
  │
  ├── accepted → pending → done → rated
  │
  ├── canceled
  │
  └── expired
```

Each state represents a different stage of the food-sharing process.

---

## Offer States

Food offers can have the following states:

```text
active
inactive
deleted
```

An offer remains active while portions are available and the offer has not expired.

---

## Project Goals

The main objectives of the project are:

* Reduce food waste among university students.
* Create a simple peer-to-peer food-sharing system.
* Encourage cooperation within the university community.
* Design a complete web application using frontend, backend, and database technologies.
* Implement user authentication, transactions, notifications, ratings, and automated database operations.
* Work with geolocation and interactive maps.
* Model a real-world application using a relational database.

---

## Future Improvements

Possible future extensions of UniBite include:

* Real-time notifications.
* Email notifications.
* Advanced user authentication.
* Mobile-friendly / responsive interface improvements.
* Search and filtering of food offers.
* Distance-based offer recommendations.
* Improved reputation and trust mechanisms.
* User reporting and moderation tools.
* REST API implementation.
* Mobile application support.

---

## Project Structure

A more detailed description of the source-code structure will be added as the project evolves.

Example:

```text
WEB_Project_26-27/
│
├── css/
├── js/
├── photos/
│   ├── profile/
│   └── offer/
├── database/
├── includes/
├── index.php
├── login.php
├── register.php
├── README.md
└── ...
```

---

## Authors

Developed as part of the **WEB Project 2026–2027**.

---

## Project Status

🚧 **Under Development**

The application is currently being developed and additional functionality, documentation, and interface improvements may be added throughout the project.
