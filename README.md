# DOCS: Documentation

## About project

In this project used AI to generate css file, finding API and for solving some problem with docker. The rest was written by myself.

### General information
- Architecture: MVC
- Lead time: 14 hours

## Screenshot

### Example News API
![News API](https://github.com/Humble-proger/Web-interface-for-reciving-data/blob/main/screenshot/1.png)

### Example Open-Meteo
![Open-Meteo](https://github.com/Humble-proger/Web-interface-for-reciving-data/blob/main/screenshot/2.png)

### Example Visual Crossing
![Visual Crossing](https://github.com/Humble-proger/Web-interface-for-reciving-data/blob/main/screenshot/3.png)

### Example GNews
![GNews](https://github.com/Humble-proger/Web-interface-for-reciving-data/blob/main/screenshot/4.png)

## How to install

The project uses docker container for create environment. You can also use XAMPP or another Apache distribution containing php, but there is no help to install the project to this distributions. This project don`t use database.

### Quick start

#### 1. Clone repository
1. Open terminal/console and clone repository. You can use `git clone https://github.com/Humble-proger/Web-interface-for-reciving-data.git`
2. Move to cloning dir: `cd Web-interface-for-reciving-data/`
3. Open docker and run command to create environment: `docker-compose up`
4. Open web browser and insert url `http://localhost:8080`

If docker created the environment you sees a web-interface. 

#### 2. Download Zip archive
1. Download zip archive with the project
2. Unzip it and open terminal/console
3. Open docker and run command to create environment: `docker-compose up`
4. Open web browser and insert url `http://localhost:8080`

If docker created the environment you sees a web-interface.

## How to use

**!!! If you living in Russia, you should activate VPN because this interface could not get content from APIs.!!!**

1. Choose one of APIs in selector
2. Click on 'Send' button for send request on chosen API
3. After the interface get data from the API. The interface shows results
4. You can click on buttons which are located at the bottom to flip the page

You can take "No results found" if:
1. You not activating VPN (Russia and may be other country)
2. API keys is not validate
3. Request is not valid

You can check API keys and other settings on ENV (`src/.env`) file. URL and parameters for request you can check on `src/App/Config/ServiceConfig.php`

## Adding other API

1. Create HTML template for the API response and move file to directory `src/App/Views/templates`. You can use syntax `{{ <key> }}` for insert values.
2. Create class for preparing response from API. For this you need to create class in directory `src/App/Models` and implement IValidateServiceData interface. In the method `prepare` you need return associative array with `totalResults` and `data` keys. If you want to insert value into template. You need to add similar key for every record of data.
3. Open request config `src/App/Config/ServiceConfig.php` and add new information about your request. Keys `name`, `url`, `params` and `vendor` is required. Value for field `vendor` contain namespace path to class for preparing data.
