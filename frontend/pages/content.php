<?php
switch ($_GET['page']) {
    case 'home':
        include 'section/hero.php';
        break;
    case 'about':
        include 'section/about.php';
        break;
    case 'services':
        include 'section/service.php';
        break;
    case 'portfolio':
        include 'section/portofolio.php';
        break;
    case 'team':
        include 'section/team.php';
        break;
    case 'contact':
        include 'section/contact.php';
        break;
    case 'testimonial':
        include 'section/testimonials.php';
        break;
    case 'why-us':
        include 'section/why-us.php';
        break;
    default:
        include 'section/hero.php';
        break;
}
?>