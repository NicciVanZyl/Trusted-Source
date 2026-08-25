## <p align="center" style="text-decoration: none !important;padding:0;margin:0;"> <br>DV 200 Semester 2</p>

<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/Logo.png"/></p>

### <p align="center" style="text-decoration: none !important;padding:0;margin:0;">Eunice van Zyl 251023</p>

## Table of Contents

* [About the Project](#about-the-project)
  * [App description](#app-description)
  * [Built With](#built-with)
  * [ERD](#erd)
* [Getting Started](#getting-started)
  * [Prerequisites](#prerequisites)
  * [How to install](#how-to-install)
  * [File Structure](#file-structure)
* [Limitations, Features and Functionality](#Limitations,-Features-and-Functionality:)
* [Concept Process](#concept-process)
   * [Wireframes](#wireframes)
   * [Figma File](#figma-file)
* [Final Outcome](#final-outcome)
    * [Mockups](#mockups)
    * [Demo Video](#demo-video)
* [Acknowledgements](#acknowledgements)

---

## About the project:

### Built with:
[![Composer](https://img.shields.io/badge/Composer-885630?logo=composer&logoColor=fff)](#)
[![MariaDB](https://img.shields.io/badge/MariaDB-003545?logo=mariadb&logoColor=white)](#)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=fff)](#)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=000)](#)
[![HTML](https://img.shields.io/badge/HTML-%23E34F26.svg?logo=html5&logoColor=white)](#)
[![PHP](https://img.shields.io/badge/php-%23777BB4.svg?&logo=php&logoColor=white)](#)
[![CSS](https://img.shields.io/badge/CSS-639?logo=css&logoColor=fff)](#)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)

### App Description:
Trusted Source is a Q&A website where users can post and answer questions. 

### ERD:
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/TrustedSourceERD.drawio.png"/></p>

---

## Getting Started:

### Prerequisites:

* [Git](https://git-scm.com/downloads)
* [Composer](https://getcomposer.org/doc/00-intro.md)
* Cloudinary Account for image uploads 

### How to install:

To get started, clone the repo:
```
git clone https://github.com/NicciVanZyl/Trusted-Source.git
```

Install all the dependencies using composer:
```
composer install
```
Add your own .env file in the Trusted Source folder:
```
.env file containing the Cloudinary name, API key and API Secret
```
Add the SQL database file to the myPHPAdmin database host:
```
Import the SQL file
```
Run the app using local host/ XAMPP:
```
start both MySQL and Apache servers 
```

### File Structure:
```text
TRUSTED-SOURCE/
├── database/
├── frontend/
│   ├── assets/
│   │   └── placeholder images/
│   │       ├── blankProfile.png
│   │       ├── Frame 20.png
│   │       ├── image.png
│   │       └── image1.png
│   ├── backend/
│   │   ├── config.php
│   │   ├── functions.php
│   │   ├── likeHandler.php
│   │   └── logout.php
│   ├── components/
│   │   ├── burgerMenu.php
│   │   ├── commentsContainer.php
│   │   ├── createPostModal.php
│   │   ├── editProfile.php
│   │   ├── flagModal.php
│   │   ├── navbar.php
│   │   ├── postCardProfile.php
│   │   ├── reportCards.php
│   │   └── toastMessage.php
│   ├── js/
│   │   └── jquery-3.7.1.min.js
│   ├── pages/
│   │   ├── archive.php
│   │   ├── home.php
│   │   ├── postDetails.php
│   │   ├── posts.php
│   │   └── profile.php
│   ├── index.php
│   ├── main.css
│   └── script.js
├── GitAssets/
├── vendor/
├── .env
├── .env.example
├── .gitattributes
├── .gitignore
├── .composer.json
├── .composer.lock
└──  Readme.md
```
---

## Limitations, Features and Functionality:

### Limitations
My limitations where:

* Users are anonymous until trusted.
* Nothing can ever be deleted.
* Some things deserve to be remembered.

### Workarounds and Features 

* Posts are archived seven days after their creation unless the post is the top rated of the week.
* Archived posts cannot be interacted with only viewed.
* Users start out at the lowest trust rank with a minimal amount of profile customization thus being anonymous.
* As users interact with the website's features they can earn achievements that will be displayed on their profile along with the date they were received.
* As the user achieves higher trust ranks they get more profile customization options.

---

## Concept Process:

### Wireframes:

<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2012.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2013.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2014.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2015.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2016.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2017.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2018.png" width="600"/></p>
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/wireframes/Frame%2019.png" width="600"/></p>

### Figma File

Want to view the wireframes in more detail?
[Figma Document](https://www.figma.com/design/S5rXOSnUx40tg9p0BuaUT2/DV200_T3?node-id=0-1&t=XSJpFeEW6ZvTbCu9-1)

---

## Final Outcome:

### Mockups:

## Desktop
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/mockups/Mockuuups%20Free%20Gaming%20Display%20Mockup.jpeg" width="600" /></p>

## Mobile
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/mockups/MockupMobile.png" width="600" /></p>

## Mixed
<p align="center"><img src="https://github.com/NicciVanZyl/Trusted-Source/blob/main/GitAssets/mockups/Mockup3.png" width="600" /></p>

---

### Demo Video:
[Google Drive Link](https://drive.google.com/file/d/1UkaMbrMtgAVLgbAV0AgidqDVJdKbaVt0/view?usp=drive_link)

---

### Authors
Eunice van Zyl 251023

### Acknowledgements
Cloudinary
