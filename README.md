<p align="center"><a href="ENV(APP_URL)" target="_blank"><img src="public\images\main\logo.png" width="400" alt="SIMEON LOGO"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<!-- <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a> -->
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Simeon E-Commerce System

Simeon E-Commerce System is a web-based platform designed to provide users with a seamless online shopping experience. The system integrates a Hybrid Recommendation System using User-Based Collaborative Filtering (UBCF) and Content-Based Filtering to recommend products based on user behavior and product similarity. In addition, the platform includes an Augmented Reality (AR) feature that allows users to visualize furniture products in their real-world environment using their device camera before making a purchase.

## Project Overview

The Simeon E-Commerce System is developed to simulate a modern online furniture store where customers can browse, search, and purchase products online. The system enhances the traditional e-commerce experience by integrating intelligent technologies that assist users in making better purchasing decisions.

One of the core features of the system is a **Hybrid Recommendation Engine** that suggests relevant products based on user interactions and product characteristics. The recommendation system uses a hybrid approach combining:

- User-Based Collaborative Filtering (UBCF)
- Content-Based Filtering

This helps improve the user shopping experience by displaying personalized product recommendations based on user behavior and product similarity.

In addition, the system includes an **Augmented Reality (AR) product visualization feature**. This allows users to view 3D models of furniture items and place them virtually in their real-world environment using their device camera. Through this feature, customers can better understand the product's size, design, and placement inside their room before making a purchase, improving confidence in online furniture shopping.

## Augmented Reality (AR) Product Visualization

The Simeon E-Commerce System includes an **Augmented Reality (AR) feature** that allows users to visualize furniture products directly in their real-world environment using their device camera. This feature enhances the shopping experience by helping customers see how a product will look and fit in their space before purchasing.

### How It Works

1. A user browses a product in the store.
2. If the product supports AR, a **"View in AR"** option becomes available on the product page.
3. When the user clicks the AR option, the system loads a **3D model of the furniture**.
4. The user’s device camera is activated.
5. The system overlays the **3D furniture model into the real-world environment** using Augmented Reality.
6. The user can:

   * Move around the object
   * Resize or reposition the furniture
   * View the item from different angles

### Purpose of the AR Feature

The AR functionality helps solve common problems in online furniture shopping, such as:

* Difficulty imagining product size
* Uncertainty about how furniture fits in a room
* Lack of real-world visualization before purchasing

By allowing customers to **virtually place furniture in their own space**, the system improves purchase confidence and reduces the risk of incorrect product choices.

### Benefits

* Better product visualization
* Improved user engagement
* Enhanced customer decision-making
* Reduced product return rates

### Technologies Used for AR

* Web-based Augmented Reality
* JavaScript
* 3D Model Rendering (GLB/GLTF)
* Browser Camera Access

The AR feature is accessible on **modern mobile devices and supported browsers**, allowing users to experience immersive product visualization without installing additional applications.


## Features

- User Registration and Login
- Product Browsing and Search
- Product Categories
- Shopping Cart System
- Order Checkout
- Admin Product Management
- Product Recommendation System
- Hybrid Recommendation Algorithm (UBCF + Content-Based)
- Guest User Tracking
- Activity Tracking (views, clicks, cart actions)

## Technologies Used

Frontend:
- HTML
- CSS
- TailwindCSS
- JavaScript

Backend:
- PHP
- Laravel Framework

Database:
- MySQL

Other Tools:
- Composer
- Git
- GitHub

## Recommendation System

The system uses a Hybrid Recommendation Algorithm composed of:

1. User-Based Collaborative Filtering (UBCF)
   - Recommends products based on similarities between users' behaviors.
   - Uses cosine similarity to measure similarity between users.

2. Content-Based Filtering
   - Recommends products based on similarity between product attributes such as category, tags, and interactions.

3. Hybrid Recommendation
   - Combines both UBCF and Content-Based results to generate final recommendations.

   ## Installation Guide

1. Clone the repository

git clone https://github.com/Chunchunmaru25/Furniture.git

2. Navigate to the project folder

cd simeon-ecommerce

3. Install dependencies

composer install
npm install
    - npm audit
    - npm audit fix

4. Copy environment file

cp .env.example .env

5. Configure database in `.env`

DB_DATABASE=Simeon_Home_Furniture
DB_USERNAME=root
DB_PASSWORD=

6. Run migrations

php artisan migrate

7. Start the server

php artisan serve
npm run dev

## Collaborators

Project Developers:

- Keith Clarence T. Duerme – Database Designer, Backend Developer, Frontend Developer
- Mira Flor Godilo – Documentation, Frontend Designer
- Jerome Oliviaga – Documentaion, Frontend Designer

Adviser:

- Doc. Liza Villanueva

## Security Vulnerabilities

If you discover a security vulnerability within the system, please send an e-mail to Kayn Moya via [kaynmoya@gmail.com](mailto:kaynmoya@gmail.com). All security vulnerabilities will be promptly addressed.

## License

This project is developed for academic purposes and is not intended for commercial use.
