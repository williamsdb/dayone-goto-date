<a name="readme-top"></a>

<!-- PROJECT LOGO -->
<br />
<div align="center">

<h3 align="center">Day One go to Date</h3>

  <p align="center">
    A simple web page to open Day One at a given date.
    <br />
  </p>
</div>

<!-- TABLE OF CONTENTS -->
<details>
  <summary>Table of Contents</summary>
  <ol>
    <li>
      <a href="#about-the-project">About The Project</a>
      <ul>
        <li><a href="#built-with">Built With</a></li>
      </ul>
    </li>
    <li>
      <a href="#getting-started">Getting Started</a>
      <ul>
        <li><a href="#prerequisites">Prerequisites</a></li>
        <li><a href="#installation">Installation</a></li>
      </ul>
    </li>
    <li><a href="#usage">Usage</a></li>
    <li><a href="#roadmap">Roadmap</a></li>
    <li><a href="#contributing">Contributing</a></li>
    <li><a href="#license">License</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="#acknowledgments">Acknowledgments</a></li>
  </ol>
</details>

<!-- ABOUT THE PROJECT -->

## About The Project

[Day One](https://dayoneapp.com/) is a popular journaling app for Mac and iOS, now owned by WordPress owner Automattic.

I have 14 years worth of entries in my Day One app and I want to know what words I used most frequently so I decided to [crack open the database](https://www.spokenlikeageek.com/2023/06/14/querying-the-day-one-database/) and see if I could find this information.

Once I had the data I wanted a nice way to display it and I decided a word cloud would be ideal.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Built With

- [PHP](https://php.net)

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- GETTING STARTED -->

## Getting Started

Running the script is very straight forward:

1. download the code
2. rename config_dummy.php to config.php
3. edit config.php to put the location of your Day One database. Read about [how to find your database in this article](https://dayoneapp.com/guides/day-one-sync/where-is-my-data-stored/).
4. open your browser and point it at date.html

You can read more about how this all works in [this blog post](https://www.spokenlikeageek.com/2026/05/20/go-to-a-specific-date-in-dayone/).

### Prerequisites

Requirements are very simple - just requires PHP and I tested on v8.3.14.

### Installation

1. Clone the repo:
   ```sh
   git clone https://github.com/williamsdb/dayone-goto-date.git
   ```

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- USAGE EXAMPLES -->

## Usage

1. Open your browser and point it to `https://<your-domain>/date.html`

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- ROADMAP -->

## Known Issues

None

See the [open issues](https://github.com/github_username/dayone-wordcloud/issues) for a full list of proposed features (and known issues).

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- CONTRIBUTING -->

## Contributing

Contributions are what make the open source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

If you have a suggestion that would make this better, please fork the repo and create a pull request. You can also simply open an issue with the tag "enhancement".
Don't forget to give the project a star! Thanks again!

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- LICENSE -->

## License

Distributed under the GNU General Public License v3.0. See `LICENSE` for more information.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- CONTACT -->

## Contact

Your Name - [@spokenlikeageek](https://twitter.com/spokenlikeageek) - [Contact](https://www.spokenlikeageek.com/contact/)

Project Link: [https://github.com/williamsdb/dayone-goto-date](https://github.com/williamsdb/dayone-goto-date)

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- ACKNOWLEDGMENTS -->

## Acknowledgments

- [Day One](https://dayoneapp.com/) for the excellent app

<p align="right">(<a href="#readme-top">back to top</a>)</p>
