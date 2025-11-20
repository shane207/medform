# OLSHCO Medical Form System

A comprehensive web application for managing student medical forms at Our Lady of the Sacred Heart College of Guimba (OLSHCO).

## Features

### Standard Features
- **Input Form**: Digital version of the OLSHCO Medical Form
- **PHP Processing**: Form data handling using $_POST
- **MySQL Database**: Secure storage of all medical records
- **Data Management**: Complete CRUD operations for medical records

### Advanced Features
- **Records Display**: Searchable and filterable list of all submitted forms
- **Digital Signatures**: Support for capturing and storing digital signatures
- **Data Export**: Export records to CSV or XLSX formats
- **PDF Generation**: Generate printable PDF versions of completed forms

## System Requirements

- PHP 7.4+
- MySQL 5.7+
- Web server (Apache/Nginx)
- Modern web browser with JavaScript enabled

## Installation

1. Clone or download this repository to your web server's document root
2. Import the database schema from `database/olshcare_db.sql`
3. Configure database connection in `config.php`
4. Access the application through your web browser

## Usage

### Submitting a New Form
1. Click on "New Form" in the navigation menu
2. Fill out all required fields in the medical form
3. Add digital signatures for both student and parent/guardian
4. Submit the form

### Viewing Records
1. Click on "View Records" in the navigation menu
2. Use search and filter options to find specific records
3. Click on a record to view details
4. Export records to CSV/XLSX or generate PDF as needed

## File Structure

- `index.php` - Main landing page
- `form.php` - Medical form input page
- `save_form.php` - Form submission handler
- `records.php` - Records listing and management
- `view_form.php` - Individual record view
- `export.php` - Data export functionality (CSV/XLSX)
- `generate_pdf.php` - PDF generation functionality
- `config.php` - Database configuration
- `header.php` & `footer.php` - Common page elements

## Credits

Developed for Our Lady of the Sacred Heart College of Guimba (OLSHCO) Medical Form System.