# KRMDev_ClearCart Module

## Overview

The **KRMDev_ClearCart** module is a Magento 2 extension that adds a "Clear Cart" functionality to your store. It provides customers with an easy way to remove all items from their shopping cart in a single action.

## Features

- **One-Click Clear Cart**: Adds a "Clear Cart" button to the shopping cart page
- **CSRF Protection**: Implements form key validation to prevent unauthorized requests
- **Smart Display**: Only displays the clear cart button when items are in the cart
- **Error Handling**: Comprehensive error handling and logging
- **JSON Response**: Returns JSON responses for better user feedback
- **Quote Management**: Properly handles quote clearing and session management

## Module Dependencies

This module requires the following Magento 2 modules:
- `Magento_Checkout`
- `Magento_Quote`

## Installation

### Option 1: Install via Composer

1. **Add the module to your composer.json**
   ```bash
   composer require krm-dev/clearcart:^1.0.0
   ```

2. **Update Magento**
   ```bash
   php bin/magento setup:upgrade
   ```

3. **Compile the code** (if needed)
   ```bash
   php bin/magento setup:di:compile
   ```

4. **Reindex** (if needed)
   ```bash
   php bin/magento indexer:reindex
   ```

### Option 2: Install via app/code

1. **Copy the module files**
   ```bash
   # From your modules directory, copy the clearcart folder to app/code
   cp -r clearcart /path/to/magento/app/code/KRMDev/
   ```
   
   The directory structure should look like:
   ```
   app/code/KRMDev/ClearCart/
   ├── Block/
   ├── Controller/
   ├── etc/
   ├── view/
   ├── composer.json
   ├── registration.php
   └── README.md
   ```

2. **Run Magento setup commands**
   ```bash
   # From your Magento root directory
   php bin/magento module:enable KRMDev_ClearCart
   php bin/magento setup:upgrade
   ```

3. **Clear the cache**
   ```bash
   php bin/magento cache:clean
   ```

4. **Compile the code** (if needed)
   ```bash
   php bin/magento setup:di:compile
   ```

## Module Components

### Block
- **ClearButton** (`Block/Cart/ClearButton.php`)
  - Renders the clear cart button on the shopping cart page
  - Provides the URL for the clear cart action
  - Implements CSRF protection with form key validation
  - Checks if cart has items before displaying the button

### Controller
- **Clear** (`Controller/Cart/Clear.php`)
  - Handles the clear cart POST request
  - Validates form key for CSRF protection
  - Removes all items from the customer's quote
  - Clears the checkout session
  - Returns JSON response with success/error messages
  - Includes comprehensive error logging

### Configuration
- **Dependency Injection** (`etc/di.xml`)
  - Dependency injection configuration for future extensions
- **Frontend Routes** (`etc/frontend/routes.xml`)
  - Defines the route: `clearcart/cart/clear`
- **Module Configuration** (`etc/module.xml`)
  - Module version: 1.0.0
  - Module dependencies specification

## Usage

After installation, customers will see a "Clear Cart" button on their shopping cart page (when the cart contains items). Clicking the button will:
1. Remove all items from the cart
2. Clear the checkout session
3. Display a success message

## Author

**Karen**  
Email: karen@kashiri.org  
Role: Magento 2 Frontend Developer