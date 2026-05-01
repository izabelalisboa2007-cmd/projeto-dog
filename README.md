# 🐶 Dog Explorer - Consumo de API com PHP e JS

O **Dog Explorer** é uma aplicação web simples e funcional que permite aos usuários explorar fotos de diversas raças de cachorros. O projeto foi desenvolvido para praticar conceitos de desenvolvimento Full-Stack, integração com APIs externas e manipulação assíncrona do DOM.

## 🚀 Tecnologias Utilizadas

* **Front-end:** HTML5, CSS3 (Responsivo) e JavaScript (Fetch API).
* **Back-end:** PHP 8.x (utilizado como Proxy para consumo de API).
* **API Externa:** [Dog CEO's Dog API](https://dog.ceo/dog-api/).
* **Servidor Local:** XAMPP (Apache).

## 🛠️ Funcionalidades

* Busca de imagens aleatórias por raça específica.
* Tratamento de erros para raças não encontradas.
* Interface totalmente responsiva (funciona em dispositivos móveis).
* Arquitetura que separa a lógica de busca (Back-end) da exibição (Front-end).

## 📋 Arquitetura do Projeto

Para evitar problemas de CORS (Cross-Origin Resource Sharing) e manter uma estrutura profissional, o projeto utiliza o PHP como um intermediário:

1. O **JavaScript** captura a entrada do usuário e faz uma requisição ao `api.php`.
2. O **PHP** consome os dados da Dog API e os formata em JSON.
3. O **JavaScript** recebe o JSON e atualiza o HTML dinamicamente.


## 📂 Estrutura de Arquivos

* `index.html`: Estrutura principal da página.
* `style.css`: Estilização e layout.
* `script.js`: Lógica de requisição assíncrona e manipulação do DOM.
* `api.php`: Ponte entre o front-end e a API externa.

