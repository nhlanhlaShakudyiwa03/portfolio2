# Replit.md

## Overview

This is a Symfony-based portfolio website designed to showcase the skills and projects of Nhlanhla Shakudyiwa, a Computer Systems Engineer. The portfolio serves as an "Integrated Systems Hub" that demonstrates expertise in both software development and systems engineering. Built with Symfony 7.3, the application features a clean, professional interface to display projects, skills, experience, and contact information to potential employers.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Backend Framework
The application is built on **Symfony 7.3**, leveraging the full-stack framework's capabilities for rapid development and maintainability. The architecture follows Symfony's standard MVC pattern with:

- **Controllers** handling HTTP requests and responses
- **Twig templates** for view rendering
- **Doctrine ORM** for database operations and entity management
- **Symfony Forms** for contact form handling
- **Symfony Mailer** for email functionality

### Database Layer
The system uses **Doctrine ORM 3.5+** with **Doctrine DBAL** for database abstraction. The database schema includes entities for:

- Projects (title, description, technologies, links)
- Skills (categories, proficiency levels)
- Experience and Education records
- Contact form submissions

**Doctrine Migrations** are configured for schema versioning and deployment consistency.

### Data Management
**Doctrine Data Fixtures** are implemented to populate the database with sample portfolio content, making development and testing easier. This includes sample projects, skills, and experience data.

### Templating and Frontend
The frontend uses **Twig templating engine** with a clean, responsive design focused on:

- Professional portfolio presentation
- Mobile-responsive layout
- Clear navigation between sections
- Downloadable CV functionality
- Contact form with validation

### Form Handling
**Symfony Form Component** with **Symfony Validator** handles:

- Contact form processing
- Input validation and sanitization
- CSRF protection
- Email notifications for new inquiries

### Configuration Management
The application uses **Symfony Config Component** for:

- Environment-specific configurations
- Service container configuration
- Database connection settings
- Email transport configuration

## External Dependencies

### Core Symfony Components
- **symfony/framework-bundle**: Core framework functionality
- **symfony/console**: Command-line interface for development tasks
- **symfony/twig-bundle**: Template engine integration
- **symfony/form**: Form creation and validation
- **symfony/validator**: Input validation
- **symfony/mailer**: Email sending capabilities
- **symfony/dotenv**: Environment variable management

### Database and ORM
- **doctrine/orm**: Object-relational mapping
- **doctrine/doctrine-bundle**: Symfony integration for Doctrine
- **doctrine/doctrine-migrations-bundle**: Database schema migrations
- **doctrine/doctrine-fixtures-bundle**: Test data management

### Infrastructure
- **PHP 8.2+**: Runtime environment with modern language features
- **Composer**: Dependency management and autoloading
- **PSR standards**: Compliance with PHP-FIG standards for logging, caching, and containers

### Development and Deployment
The application is designed to run on **Replit** with easy deployment and version control integration. The portfolio includes links to GitHub repositories and demonstrates version control best practices.

### Email Services
Configured to work with various email providers through Symfony Mailer's transport system for contact form notifications and inquiries.