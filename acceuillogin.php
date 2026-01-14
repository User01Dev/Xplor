<?php
// Start session at the VERY beginning
session_start();

// If user is not logged in, redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    // Destroy all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>XplorTN</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
  <link rel="icon" href="logo.png" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: linear-gradient(to bottom, #ffffff, #f2f6ff);
      color: #0f2c3f;
      max-height: 84vh;
    }

    /* ================= HEADER ================= */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 25px 80px;
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #0f2c3f;
    }

    nav {
      display: flex;
      gap: 35px;
      align-items: center;
    }

    nav a {
      text-decoration: none;
      color: #0f2c3f;
      font-weight: 500;
      font-size: 15px;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .signup-btn, .user-menu-btn, .logout-btn {
      background: #0f2c3f;
      color: white;
      padding: 10px 22px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .user-menu-btn:hover, .logout-btn:hover {
      background: #1c4e6b;
      transform: translateY(-2px);
    }

    .logout-btn {
      background: #ff3b7f;
    }

    .logout-btn:hover {
      background: #ff2f8f;
    }

    .user-menu {
      position: relative;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-avatar {
      width: 35px;
      height: 35px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 14px;
    }

    .user-name {
      font-weight: 600;
      color: #0f2c3f;
    }

    .lang {
      font-weight: 500;
      cursor: pointer;
    }

    /* Dropdown menu for user */
    .user-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      padding: 10px 0;
      min-width: 180px;
      z-index: 1000;
      display: none;
      margin-top: 10px;
    }

    .user-menu:hover .user-dropdown {
      display: block;
    }

    .user-dropdown a {
      display: block;
      padding: 10px 20px;
      color: #0f2c3f;
      text-decoration: none;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .user-dropdown a:hover {
      background: #f2f6ff;
      color: #1c4e6b;
    }

    .user-dropdown .divider {
      height: 1px;
      background: #e0e0e0;
      margin: 8px 0;
    }

    /* Welcome message */
    .welcome-message {
      position: fixed;
      top: 100px;
      right: 30px;
      background: linear-gradient(135deg, #23d160 0%, #27ae60 100%);
      color: white;
      padding: 15px 25px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(46, 204, 113, 0.3);
      z-index: 9999;
      animation: slideInRight 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      display: flex;
      align-items: center;
      gap: 10px;
      transform-origin: top right;
      border-left: 5px solid #27ae60;
    }

    .welcome-message i {
      font-size: 20px;
      animation: heartbeat 1.5s infinite;
    }

    .welcome-message::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 0 0 15px 15px;
      animation: progressBar 5s linear;
    }

    /* ================= HERO ================= */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px;
      margin-top: -60px;
    }

    .hero-text {
      max-width: 520px;
    }

    .hero-text small {
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: 600;
      color: #1c4e6b;
    }

    .hero-text h1 {
      font-size: 30px;
      line-height: 1.2;
      white-space: nowrap;
      max-width: none;
    }
    
    .hero-text h2 {
      font-size: 40px;
      line-height: 1.6;
    }

    .hero-text p {
      color: #6b7280;
      font-size: 16px;
      margin-bottom: 30px;
      max-width: 420px;
    }

    .hero-text button {
      background: #0f2c3f;
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 25px;
      font-size: 15px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .hero-image {
      position: relative;
      width: 3000px;
    }

    .hero-image img {
      width: 100%;
      border-radius: 10px;
      margin-left: 70px;
      height: 100%;
    }
    
    /* ================= STATS ================= */
    .stats {
      background: #ffffff;
      padding: 60px 80px;
      display: flex;
      justify-content: center;
      gap: 120px;
      text-align: center;
    }

    .stat-item img {
      width: 100px;
      margin-bottom: 15px;
    }

    .stat-item h3 {
      font-size: 32px;
      font-weight: 700;
      color: #0f2c3f;
      margin-bottom: 5px;
    }

    .stat-item p {
      font-size: 20px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #0f2c3f;
    }
    
    /* ================= MISSION ================= */
    .mission {
      background: #e9f4f8;
      padding: 80px 80px 100px;
      text-align: center;
    }

    .mission h2 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .mission-desc {
      max-width: 650px;
      margin: 0 auto 60px;
      color: #374151;
      font-size: 16px;
      line-height: 1.6;
    }

    .mission-cards {
      display: flex;
      justify-content: center;
      gap: 40px;
    }

    .mission-card {
      background: #ffffff;
      width: 260px;
      padding: 60px 25px 35px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.08);
      position: relative;
    }

    .mission-icon {
      width: 70px;
      height: 70px;
      background: #ffffff;
      border-radius: 50%;
      position: absolute;
      top: -35px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    .mission-icon img {
      width: 35px;
    }

    .mission-card h3 {
      margin-top: 15px;
      font-size: 18px;
      font-weight: 700;
    }

    .mission-card p {
      font-size: 14px;
      color: #4b5563;
      margin-top: 10px;
      line-height: 1.5;
    }

    /* ================= FULL-WIDTH VIDEO ================= */
    .video-section-full {
      width: 100%;
      height: 0;
      padding-bottom: 56.25%; /* 16:9 aspect ratio */
      position: relative;
      margin: 0px 0;
    }

    .video-section-full iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: none;
    }
    
    /* ================= SPLIT IMAGE-TEXT SECTION ================= */
    .split-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0px 0;
      gap: 0;
      background: #ffffff;
    }

    .split-text {
      flex: 1;
      padding: 0 80px;
    }

    .split-text h2 {
      font-size: 35px;
      font-weight: 700;
      margin-bottom: 20px;
      line-height: 1.3;
      margin-left: 90px;
    }

    .split-text p {
      font-size: 25px;
      color: #202020ff;
      line-height: 1.6;
      margin-bottom: 30px;
      max-width: 500px;
      margin-left: 90px;
    }

    .split-text button {
      background: none;
      border: 2px solid #0f2c3f;
      padding: 10px 25px;
      border-radius: 25px;
      width: 30%;
      font-weight: 500;
      cursor: pointer;
      color: #0f2c3f;
      transition: all 0.3s ease;
      margin-left: 90px;
    }

    .split-text button:hover {
      background: #0f2c3f;
      color: white;
    }

    /* ================= QUIZ SECTION ================= */
    .quiz-section {
      position: relative;
      background-color: #063847;
      padding: 120px 140px;
      min-height: 420px;
      overflow: hidden;
    }

    /* ================= CONTENT ================= */
    .quiz-content {
      max-width: 520px;
      color: #ffffff;
      margin-left: 120px;
    }

    /* ================= DATE ================= */
    .quiz-date {
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1px;
      margin-bottom: 40px;
    }

    .quiz-date span {
      display: block;
    }

    /* ================= TITLE ================= */
    .quiz-content h2 {
      font-size: 30px;
      font-weight: 500;
      line-height: 1.45;
      margin-bottom: 30px;
      margin-left: 80px;
    }

    /* ================= BUTTON ================= */
    .quiz-btn {
      background: transparent;
      color: #ffffff;
      border: 1.8px solid #ff2f8f;
      padding: 10px 28px;
      border-radius: 999px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-left: 400px;
    }

    .quiz-btn:hover {
      background: #ff2f8f;
      color: #ffffff;
    }

    /* ================= DECORATIVE LINES ================= */
    .quiz-line {
      position: absolute;
      pointer-events: none;
    }

    /* Loop line */
    .line-top {
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      width: 240px;
    }

    /* Vertical line */
    .line-center {
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      height: 100%;
    }
    
    .quiz-date {
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 20px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #ffffff;
      gap: 6px;
      margin-left: -600px;
    }

    .quiz-date .divider {
      width: 14px;
      height: 2px;
      background-color: #ffffff;
    }

    .quiz-date span {
      line-height: 1;
    }
    
    .quiz-datee {
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 20px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #000000ff;
      gap: 6px;
      margin-left: -600px;
    }

    .quiz-datee .divider {
      width: 14px;
      height: 2px;
      background-color: #000000ff;
    }

    .quiz-datee span {
      line-height: 1;
    }

    /* ================= RIGHT TOP DECORATIVE LINES ================= */
    .avis-lines-right {
      position: absolute;
      top: 55px;
      right: 75px;
      width: 120px;
      z-index: 1;
      pointer-events: none;
    }

    .avis-lines-right img {
      width: 100%;
      height: auto;
      display: block;
    }
    
    /* ================= AVIS VISITEURS ================= */
    .avis {
      background: #eaf6fa;
      padding: 90px 80px 110px;
      position: relative;
    }

    /* title */
    .avis h2 {
      font-size: 35px;
      font-weight: 600;
      color: #0f2c3f;
      margin-bottom: 60px;
    }

    /* SHORT vertical pink line */
    .avis-line {
      position: absolute;
      top: 0px;
      left: 50%;
      width: 2px;
      height: 160px;
      background: #ff2f8f;
      transform: translateX(-50%);
    }

    /* cards container */
    .avis-cards {
      display: flex;
      gap: 35px;
      justify-content: center;
    }

    /* card */
    .avis-card {
      width: 250px;
      background: #ffffff;
      border-radius: 12px;
      padding: 55px 25px 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      position: relative;
    }

    /* avatar */
    .avis-avatar {
      position: absolute;
      top: -32px;
      left: 50%;
      transform: translateX(-50%);
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: #ffffff;
      box-shadow: 0 0 0 4px #eaf6fa;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .avis-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* name */
    .avis-card h3 {
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 2px;
      text-align: center;
    }

    /* role */
    .avis-card span {
      font-size: 12px;
      color: #8a94a6;
      display: block;
      text-align: center;
    }

    /* stars (LEFT aligned) */
    .avis-stars {
      margin: 14px 0 10px;
      color: #f6b100;
      font-size: 13px;
    }

    /* text */
    .avis-card p {
      font-size: 12.5px;
      line-height: 1.6;
      color: #4b5563;
      text-align: center;
    }

    /* button center */
    .avis-btn {
      margin: 55px auto 0;
      display: block;
      padding: 7px 22px;
      border-radius: 999px;
      background-color: #ffffff;
      border: 1.5px solid #0f2c3f;
      color: #0f2c3f;
      font-size: 13px;
      cursor: pointer;
      width: 15%;
      height: 20%;
    }
    
    .avis-btn:hover {
      background-color: #0f2c3f;
      color: #ffffff;
    }

    /* arrows bottom-right */
    .avis-arrows {
      position: absolute;
      bottom: 120px;
      right: 80px;
      display: flex;
      gap: 50px;
    }

    .avis-arrow {
      width: 50px;
      height: 50px;
      background: #0f2c3f;
      border-radius: 8px;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    /* pagination bottom-left */
    .avis-pagination {
      position: absolute;
      bottom: 40px;
      left: 80px;
      font-size: 13px;
      color: #0f2c3f;
      font-weight: 600;
    }

    /* zigzag decoration placeholder */
    .avis-zigzag {
      position: absolute;
      top: 30px;
      right: 0px;
    }
    
    .avis-zigzagg {
      position: absolute;
      top: 90px;
      right: 0px;
    }
    
    .avis-zigzaggg {
      position: absolute;
      top: 150px;
      right: 0px;
    }
    
    /* ================= ARTICLE & GUIDE ================= */
    .articles {
      background: #ffffff;
      padding: 100px 80px;
      position: relative;
    }

    /* header */
    .articles-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 60px;
    }

    .articles-header h2 {
      font-size: 32px;
      font-weight: 600;
      color: #0f2c3f;
    }

    /* date (07 / 08) */
    .articles-date {
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
      color: #0f2c3f;
    }

    .articles-date .divider {
      width: 14px;
      height: 2px;
      background: #0f2c3f;
      margin: 4px 0;
    }

    /* cards */
    .articles-cards {
      display: flex;
      gap: 35px;
      justify-content: center;
    }

    .article-card {
      width: 280px;
      background: #ffffff;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      overflow: hidden;
      padding-bottom: 25px;
    }

    .article-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    /* title */
    .article-card h3 {
      font-size: 16px;
      font-weight: 600;
      color: #0f2c3f;
      padding: 18px 20px 15px;
    }

    /* button */
    .article-card button {
      margin-left: 20px;
      padding: 6px 18px;
      border-radius: 999px;
      border: 1.5px solid #0f2c3f;
      background: transparent;
      color: #0f2c3f;
      font-size: 13px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .article-card button:hover {
      background: #0f2c3f;
      color: #ffffff;
    }
    
    /* ================= ARTICLE & GUIDE ================= */
    .article-section {
      background: #ffffff;
      padding: 90px 80px 120px;
      position: relative;
    }

    /* Header */
    .article-header {
      text-align: center;
      margin-bottom: 60px;
    }

    .article-header h2 {
      font-family: "Playfair Display", serif;
      font-size: 32px;
      font-weight: 600;
      color: #0f2c3f;
    }

    /* Cards container */
    .article-cards {
      display: flex;
      justify-content: center;
      gap: 40px;
    }

    /* Card */
    .article-card {
      width: 280px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 14px 35px rgba(15, 44, 63, 0.12);
      overflow: hidden;
      position: relative;
    }

    /* Image */
    .article-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    /* Title */
    .article-card h3 {
      font-family: "Playfair Display", serif;
      font-size: 18px;
      font-weight: 600;
      color: #0f2c3f;
      padding: 18px 22px 14px;
      line-height: 1.35;
      text-transform: lowercase;
    }

    /* Button */
    .article-card button {
      font-family: "Inter", sans-serif;
      margin: 0 0 22px 22px;
      padding: 6px 18px;
      border-radius: 999px;
      border: 1.5px solid #0f2c3f;
      background: transparent;
      color: #0f2c3f;
      font-size: 12.5px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: lowercase;
    }

    .article-card button:hover {
      background: #0f2c3f;
      color: #ffffff;
    }

    /* Date (left side) */
    .article-date {
      position: absolute;
      left: -45px;
      top: 80px;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-family: "Inter", sans-serif;
      font-size: 14px;
      font-weight: 600;
      color: #0f2c3f;
    }

    .article-date .divider {
      width: 14px;
      height: 2px;
      background: #0f2c3f;
      margin: 6px 0;
    }
    
    .article-card {
      position: relative;
      overflow: visible !important;
    }

    .articles-date {
      position: absolute;
      left: -70px;
      top: 60px;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 16px;
      font-weight: 700;
      color: red;
      z-index: 9999;
    }

    .articles-date .divider {
      width: 14px;
      height: 2px;
      background: #0f2c3f;
      margin: 4px 0;
    }

    .article-item {
      position: relative;
      overflow: visible;
    }

    .articles-date {
      position: absolute;
      left: -60px;
      top: 110px;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
      color: #0f2c3f;
      z-index: 10;
    }

    .articles-date .divider {
      width: 14px;
      height: 2px;
      background-color: #0f2c3f;
      margin: 4px 0;
    }
    
    .article-card {
      background: #fff;
      border-radius: 18px;
      padding: 20px;
      box-shadow: 0 20px 40px rgba(15, 44, 63, 0.08);
    }
    
    .articles {
      padding: 80px 0 100px;
    }

    .articles-title {
      margin-left: 120px;
      font-size: 28px;
      font-weight: 600;
      color: #0f2c3f;
    }
    
    .articles-wrapper {
      display: flex;
      gap: 40px;
      margin-top: 40px;
      margin-left: 120px;
    }
    
    .article-item {
      position: relative;
    }
    
    .articles-date {
      position: absolute;
      left: -45px;
      top: 80px;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
      color: #0f2c3f;
    }
    
    .articles-date .divider {
      width: 14px;
      height: 2px;
      background: #0f2c3f;
      margin: 4px 0;
    }
    
    .article-card {
      width: 320px;
      background: #ffffff;
      border-radius: 18px;
      padding: 20px;
      box-shadow: 0 20px 40px rgba(15, 44, 63, 0.08);
    }
    
    .article-card h3 {
      font-size: 18px;
      font-weight: 700;
      color: #023646;
      margin: 18px 0 14px;
      line-height: 1.4;
    }
    
    .article-card button {
      padding: 6px 16px;
      border-radius: 999px;
      border: 1.5px solid #0f2c3f;
      background: transparent;
      color: #0f2c3f;
      font-size: 12px;
      cursor: pointer;
    }
    
    .articles-wrapper {
      display: flex;
      gap: 40px;
      margin-top: 40px;
      margin-right: 160px;
    }
    
    .articles-wrapper {
      display: flex;
      gap: 40px;
      margin-top: 40px;
      margin-left: 250px;
    }
    
    .articles-date {
      position: absolute;
      left: -55px;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
      color: #0f2c3f;
    }
    
    .articles-date .divider {
      width: 14px;
      height: 2px;
      background: #0f2c3f;
      margin: 4px 0;
    }
    
    .articles-date.first {
      top: 90px;
    }

    .articles-date.second {
      top: 300px;
    }
    
    /* ===============================
       CONTACT SECTION
    ================================ */
    .contact-section {
      position: relative;
      background: #eaf6fa;
      padding: 70px 120px;
      margin-top: 0px;
    }

    /* ===============================
       SMALL TITLE (contact)
    ================================ */
    .contact-section .contact-label {
      font-family: serif;
      font-size: 20px;
      font-weight: 600;
      color: #023646;
      margin-bottom: 6px;
    }

    /* ===============================
       MAIN QUESTION TEXT
    ================================ */
    .contact-section .contact-text {
      font-family: serif;
      font-size: 18px;
      font-weight: 500;
      line-height: 1.6;
      color: #023646;
      max-width: 720px;
    }

    /* ===============================
       PILL BUTTON (Entrer en contact)
    ================================ */
    .contact-pill {
      position: absolute;
      top: 30px;
      left: 50%;
      transform: translateX(-50%);
      padding: 6px 18px;
      border-radius: 999px;
      border: 1.5px solid #ff3b7f;
      background: transparent;
      color: #ff3b7f;
      font-size: 12px;
      font-weight: 500;
    }

    /* ===============================
       RIGHT VERTICAL TEXT + ARROW
    ================================ */
    .contact-vertical {
      position: absolute;
      right: 24px;
      top: 50%;
      transform: translateY(-50%);
      writing-mode: vertical-rl;
      text-orientation: mixed;
      font-size: 12px;
      font-weight: 500;
      color: #0f2c3f;
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    /* arrow line */
    .contact-vertical::before {
      content: "";
      display: block;
      width: 1px;
      height: 32px;
      background: #0f2c3f;
    }
    
    .contact-pill {
      position: absolute;
      top: 30px;
      left: 50%;
      transform: translateX(-50%);
      padding: 6px 18px;
      border-radius: 999px;
      border: 1.5px solid #ff3b7f;
      background: transparent;
      background-color: white;
      color: #ff3b7f;
      font-size: 12px;
      font-weight: 500;
      font-family: inherit;
      cursor: pointer;
      outline: none;
    }

    /* OPTIONAL – subtle hover (can remove if you want exact static look) */
    .contact-pill:hover {
      background: #ff3b7f;
      color: #ffffff;
    }
    
    /* ================= FOOTER ================= */
    .footer {
      background: #063847;
      padding: 30px 80px;
    }

    .footer-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: #ffffff;
    }

    /* logo */
    .footer-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 18px;
    }

    .footer-logo img {
      width: 28px;
    }

    /* links */
    .footer-links,
    .footer-contact {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .footer-links a,
    .footer-contact a {
      color: #ffffff;
      text-decoration: none;
      font-size: 13px;
      opacity: 0.85;
    }

    .footer-links a:hover,
    .footer-contact a:hover {
      opacity: 1;
    }

    /* info */
    .footer-info {
      font-size: 13px;
      line-height: 1.6;
      opacity: 0.9;
    }

    /* social */
    .footer-social {
      display: flex;
      gap: 15px;
    }

    .footer-social img {
      width: 30px;
      filter: brightness(0) invert(1);
      cursor: pointer;
    }

    /* Animations */
    @keyframes slideInRight {
      0% {
        opacity: 0;
        transform: translateX(100%) rotate(10deg);
      }
      100% {
        opacity: 1;
        transform: translateX(0) rotate(0);
      }
    }
    
    @keyframes heartbeat {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
    
    @keyframes progressBar {
      from { width: 100%; }
      to { width: 0%; }
    }
    
    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      header, .hero, .stats, .mission, .quiz-section, .avis, .articles, .contact-section {
        padding-left: 40px;
        padding-right: 40px;
      }
      
      .header-right {
        gap: 15px;
      }
      
      .user-menu {
        flex-direction: column;
        gap: 5px;
      }
    }
    
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        gap: 20px;
        padding: 20px;
      }
      
      nav {
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
      }
      
      .header-right {
        width: 100%;
        justify-content: center;
      }
      
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 40px 20px;
      }
      
      .hero-text h1, .hero-text h2 {
        white-space: normal;
      }
      
      .stats {
        flex-direction: column;
        gap: 40px;
      }
      
      .mission-cards {
        flex-direction: column;
        align-items: center;
      }
      
      .avis-cards, .articles-cards {
        flex-direction: column;
        align-items: center;
      }
      
      .user-menu {
        position: static;
      }
      
      .user-dropdown {
        position: fixed;
        top: auto;
        bottom: 0;
        left: 0;
        right: 0;
        border-radius: 20px 20px 0 0;
      }
      
      .welcome-message {
        position: fixed;
        top: 20px;
        right: 20px;
        left: 20px;
        text-align: center;
      }
      .main-nav {
  display: flex;
  gap: 30px;
  align-items: center;
}

/* Dropdown container */
.dropdown {
  position: relative;
}

/* Main link */
.dropdown-toggle {
  text-decoration: none;
  color: #0f2c3f;
  font-weight: 500;
  cursor: pointer;
}

/* Hidden menu */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  min-width: 180px;
  padding: 10px 0;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  border-radius: 6px;
  display: none;
  z-index: 1000;
}

/* Dropdown links */
.dropdown-menu a {
  display: block;
  padding: 10px 18px;
  color: #0f2c3f;
  text-decoration: none;
  font-size: 14px;
}

.dropdown-menu a:hover {
  background: #f0f6ff;
}

/* Show on hover */
.dropdown:hover .dropdown-menu {
  display: block;
}
.logo {
  display: flex;
  align-items: center;
  gap: 8px; /* espace entre l’image et le texte */
}

.logo img {
  height: 32px; /* ajuste si besoin */
  width: auto;
}

.logo span {
  font-size: 18px;
  font-weight: 600;
  color: #0f2c3f;
}
.aa{
  text-decoration: none;
  color: #023646;
}

.sss{
  color: white;
  text-decoration: none;
}
    }
    .main-nav {
  display: flex;
  gap: 30px;
  align-items: center;
}

/* Dropdown container */
.dropdown {
  position: relative;
}

/* Main link */
.dropdown-toggle {
  text-decoration: none;
  color: #0f2c3f;
  font-weight: 500;
  cursor: pointer;
}

/* Hidden menu */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  min-width: 180px;
  padding: 10px 0;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  border-radius: 6px;
  display: none;
  z-index: 1000;
}

/* Dropdown links */
.dropdown-menu a {
  display: block;
  padding: 10px 18px;
  color: #0f2c3f;
  text-decoration: none;
  font-size: 14px;
}

.dropdown-menu a:hover {
  background: #f0f6ff;
}

/* Show on hover */
.dropdown:hover .dropdown-menu {
  display: block;
}
.logo img {
  height: 40px;      /* ajuste si besoin */
  width: auto;
  display: block;
}
.logo {
  display: flex;
  align-items: center;
  gap: 8px; /* espace entre l’image et le texte */
}

.logo img {
  height: 32px; /* ajuste si besoin */
  width: auto;
}

.logo span {
  font-size: 18px;
  font-weight: 600;
  color: #0f2c3f;
}
.aa{
  text-decoration: none;
  color: #023646;
}

  </style>
</head>

<body>

<?php
// Show welcome message only once per session
if (!isset($_SESSION['welcome_shown'])) {
    echo '<div class="welcome-message" id="welcomeMessage">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Welcome back, ' . htmlspecialchars($_SESSION['first_name']) . '!</strong>
                <p>You are now logged in to XplorTN</p>
            </div>
          </div>';
    $_SESSION['welcome_shown'] = true;
}
?>

<!-- HEADER -->
<header id="header">
 <div class="logo">
    <img src="logo.png" alt="XplorTN">
    <span><a href="acceuillogin.php" class="aa">Xplor</a></span>
  </div>

    <nav class="main-nav">
  <div class="nav-item dropdown">
    <a href="#" class="dropdown-toggle">
      Sites et Monuments ▼
    </a>

    <div class="dropdown-menu">
      <a href="douggalogin.php">Dougga</a>
      <a href="kairouanlogin.php">Kairouan</a>
      <a href="matmatalogin.php">Matmata</a>
    </div>
  </div>

  <a href="galerielogin.php">Galerie</a>
  <a href="#">Défis et jeux ▼</a>
  <a href="contactlogin.php">Contact</a>
</nav>

  <div class="header-right">
    <div class="user-menu">
      <div class="user-avatar">
        <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
      </div>
      <span class="user-name"><?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
      <div class="user-dropdown">
        
        
        <div class="divider"></div>
        <a href="?logout=1" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
    
    <div class="lang">FR ▼</div>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-text">
    <h1><small>WHERE CULTURE MEETS ADVENTURE</small></h1>
    <h2>Explorez la<br/>Tunisie</h2><br>
    <p>
      XplorTn est une plateforme digitale qui <br> permet de découvrir
      et vivre le patrimoine <br>tunisien.
    </p>
    <button>
      Explorer maintenant →
    </button>
  </div>

  <div class="hero-image">
    <img src="headerimage.png" alt="Tunisie" />
    <div class="circle"></div>
  </div>
</section>

<!-- STATS SECTION -->
<section class="stats">
  <div class="stat-item">
    <img src="Parthenon.png" alt="Sites">
    <h3>+120</h3>
    <p>SITES PATRIMONIAUX</p>
  </div>

  <div class="stat-item">
    <img src="Handshake.png" alt="Artisans">
    <h3>+45</h3>
    <p>ARTISANS PARTENAIRES</p>
  </div>

  <div class="stat-item">
    <img src="Profil.png" alt="Users">
    <h3>+5000</h3>
    <p>UTILISATEURS ACTIFS</p>
  </div>
</section>

<!-- MISSION SECTION -->
<section class="mission">
  <h2>Notre mission</h2>
  <p class="mission-desc">
    Ce site a pour objectif de sensibiliser à la richesse du
    patrimoine tunisien, de préserver notre héritage culturel et
    de transmettre son importance aux générations futures.
  </p>

  <div class="mission-cards">
    <div class="mission-card">
      <div class="mission-icon">
        <img src="Archeology.png" alt="Préserver">
      </div>
      <h3>Préserver</h3>
      <p>Protéger les sites et monuments historiques</p>
    </div>

    <div class="mission-card">
      <div class="mission-icon">
        <img src="storytelling.png" alt="Transmettre">
      </div>
      <h3>Transmettre</h3>
      <p>Partager l'histoire et la culture tunisienne</p>
    </div>

    <div class="mission-card">
      <div class="mission-icon">
        <img src="worldwide location.png" alt="Valoriser">
      </div>
      <h3>Valoriser</h3>
      <p>Encourager un tourisme responsable</p>
    </div>
  </div>
</section>

<!-- FULL-WIDTH VIDEO SECTION -->
<section class="video-section-full">
  <iframe 
    src="https://www.youtube.com/embed/MrwJz0uoERk" 
    title="Découvrez la Tunisie" 
    frameborder="0" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
    allowfullscreen>
  </iframe>
</section>

<!-- SPLIT IMAGE-TEXT SECTION -->
<section class="split-section">
  <div class="split-text">
    <h2>Découvrez le patrimoine <br> unique de la Tunisie</h2>
    <p>
      Voyagez à travers l'histoire, les traditions et les lieux emblématiques
      de la Tunisie. Explorez un patrimoine riche où chaque région révèle une
      identité unique, entre mémoire, culture et paysages authentiques.
    </p>
    <button>En savoir plus</button>
  </div>
  <div class="split-image">
    <img src="tata.png" alt="Tunisie" />
  </div>
</section>

<section class="quiz-section">
  <!-- lignes décoratives -->
  <img src="Vector 20.png" class="quiz-line line-top" alt="">
  <img src="line-center.png" class="quiz-line line-center" alt="">

  <div class="quiz-content">
    <div class="quiz-date">
      <span class="top">05</span>
      <span class="divider"></span>
      <span class="bottom">08</span>
    </div>

    <h2>
      Tu veux tester ton niveau<br>
      de connaissance du<br>
      patrimoine tunisien ?
    </h2>

    <button class="quiz-btn">Clique ici</button>
  </div>
</section>

<section class="avis">
  <h2>avis visiteurs</h2>
  
  <!-- decorative elements -->
  <div class="avis-line"></div>

  <img src="vector 22.png" class="avis-zigzag" alt=""><br>
  <img src="vector 22.png" class="avis-zigzagg" alt=""><br>
  <img src="vector 22.png" class="avis-zigzaggg" alt="">

  <div class="avis-cards">
    <div class="avis-card">
      <div class="avis-avatar">
        <img src="client 1.png">
      </div>
      <h3>Sara Jay</h3>
      <span>Traveller</span>
      <div class="avis-stars">★★★★★</div>
      <p>
        Before we define any approach, we need to
        deline the brands overall goal. We then need
        to dive.
      </p>
    </div>

    <div class="avis-card">
      <div class="avis-avatar">
        <img src="client 2.png">
      </div>
      <h3>Cristian Daniel</h3>
      <span>Traveller</span>
      <div class="avis-stars">★★★★★</div>
      <p>
        Before we define any approach, we need to
        deline the brands overall goal. We then need
        to dive.
      </p>
    </div>

    <div class="avis-card">
      <div class="avis-avatar">
        <img src="client 3.png">
      </div>
      <h3>Kausar Hasan</h3>
      <span>Traveller</span>
      <div class="avis-stars">★★★★★</div>
      <p>
        Before we define any approach, we need to
        deline the brands overall goal. We then need
        to dive.
      </p>
    </div>

    <div class="avis-card">
      <div class="avis-avatar">
        <img src="client 4.png">
      </div>
      <h3>maher maroani</h3>
      <span>Traveller</span>
      <div class="avis-stars">★★★★★</div>
      <p>
        Before we define any approach, we need to
        deline the brands overall goal. We then need
        to dive.
      </p>
    </div>
  </div>

  <button class="avis-btn">partager votre expérience</button>

  <div class="quiz-content">
    <div class="quiz-datee">
      <span class="top">06</span>
      <span class="divider"></span>
      <span class="bottom">08</span>
    </div>

    <div class="avis-arrows">
      <div class="avis-arrow"><</div>
      <div class="avis-arrow">></div>
    </div>
  </div>
</section>

<section class="articles">
  <h2 class="articles-title">Article et guide</h2>

  <div class="articles-wrapper">
    <div class="article-item">
      <div class="articles-date first">
        <span>07</span>
        <div class="divider"></div>
        <span>08</span>
      </div>

      <div class="articles-date second">
        <span>08</span>
        <div class="divider"></div>
        <span>08</span>
      </div>

      <div class="articles-cards">
        <div class="article-card">
          <img src="img1.png" alt="">
          <h3>top 10 des lieux amazigh à visiter</h3>
          <button>en savoir plus</button>
        </div>

        <div class="article-card">
          <img src="img2.png" alt="">
          <h3>guide complet de matmata</h3>
          <button>en savoir plus</button>
        </div>

        <div class="article-card">
          <img src="img3.png" alt="">
          <h3>circuit du trois jours au Sud</h3>
          <button>en savoir plus</button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="contact-section">
  <button class="contact-pill">Entrer en contact</button>

  <div class="contact-label">contact</div>
  <div class="contact-text">
    Avez-vous des questions ? Ou peut-être un besoin professionnel ?
  </div>

  <a href="#header" class="contact-vertical">
    Retour en haut
  </a>
</section>

<footer class="footer">
  <div class="footer-container">
    <!-- Logo -->
    <div class="footer-logo">
      <img src="logo2.png" alt="XplorTn">
      <span>XplorTn</span>
    </div>

    <!-- Links -->
    <div class="footer-links">
      <a href="#">Plan du site</a>
      <a href="#">Mentions légales</a>
      <a href="#">Cookies</a>
    </div>

    <!-- Contact -->
    <div class="footer-contact">
      <a href="#">Contact</a>
      <a href="#">Aide</a>
    </div>

    <!-- Info -->
    <div class="footer-info">
      <p>+216 80 100 196</p>
      <p>xplortn@gmail.com</p>
    </div>

    <!-- Social -->
    <div class="footer-social">
      <a href="#"><img src="facebook.png" alt="Facebook"></a>
      <a href="#"><img src="insta.png" alt="Instagram"></a>
      <a href="#"><img src="whats.png" alt="Whatsapp"></a>
    </div>
  </div>
</footer>

<script>
// Auto-hide welcome message after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const welcomeMessage = document.getElementById('welcomeMessage');
    if (welcomeMessage) {
        setTimeout(() => {
            welcomeMessage.style.animation = 'fadeOut 0.5s ease';
            setTimeout(() => {
                welcomeMessage.style.display = 'none';
            }, 500);
        }, 5000);
    }

    // Logout confirmation
    const logoutBtn = document.querySelector('a[href*="logout"]');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    }
});
</script>

</body>
</html>