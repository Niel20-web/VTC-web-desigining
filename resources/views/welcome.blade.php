<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dev Space Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <style>
        
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: "open sans";
        }
        body {
            background-color: #dadbf1;
            line-height: 1.6; /* Added for better readability */
        }

        
        nav {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            background-color: black;
            padding: 30px 5%; 
        }
        .logo {
            color: white;
            font-size: 1.2rem;
        }
        .logo h1 {
            font-style: italic; 
        }
        .links ul {
            display: flex;     
            list-style-type: none;               
            gap: 20px; 
            align-items: center; 
        }

    
        .links a {
            display: inline-block; 
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }
        .li {
            border: 1px solid grey;
            background-color: #252525;
            color: white;
            padding: 10px 30px;
        }
        .li:hover {
            background-color: #333;
        }
        #contact {
            background-color: #4C5FD5;
            color: #fff;
            border: 2px solid #4C5FD5;
            border-radius: 10px;
            padding: 10px 30px;
        }
        #contact:hover {
            background-color: #fff;
            color: #4C5FD5;
        }

    
        section {
            text-align: center;
            padding: 60px 20px; 
        }
        section h1 {
            font-size: 3rem; 
            color: black;
            font-weight: 800;
            margin-bottom: 50px; 
        }

       
        .card-container {
            max-width: 1200px; 
            margin: 0 auto;    
            padding: 0 20px;   
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

    
        .card {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: left;
            border-bottom: 5px solid transparent;
            transition: 0.4s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            border-bottom-color: #4C5FD5;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

    
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            display: inline-block;
        }
    
        .card-title {
            font-weight: 800;
            font-size: 1.4rem;
            color: #222;
            margin-bottom: 15px;
        }
    
        .card-text {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 25px;
            min-height: 80px;
        }
        
        .card-link {
            text-decoration: none;
            color: #4C5FD5;
            font-weight: bold;
            font-size: 0.9rem;
        }

    </style>
</head>
<body>
    <nav>
        <div class="logo">
        
            <h1>Dev Space</h1>
        </div>
        <div class="links">
            <ul>
                <li> <a class="li" href="https://www.ravbug.com/bsod/bsod10/"target="_blank">Home</a></li>
                <li> <a class="li" href="https://www.wikipedia.org/" target="_blank">Projects</a></li>
                <li> <a id="contact" href="https://youtu.be/QDia3e12czc?si=aUvTLPly7xQcUxKp"target="_blank">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section>
        <h1>We Are Developers</h1>
        <div class="card-container">
            
        
            <div class="card">
                <span class="card-icon">⚡</span>
                <h3 class="card-title">Frontend Mastery</h3>
                <p class="card-text">
                    Crafting pixel-perfect user interfaces using HTML5, CSS3, 
                    modern JS frameworks, and responsive design systems.
                </p>
                <a href="https://frontendmasters.com/guides/front-end-handbook/2019/?" class="card-link" target="_blank">Learn More &rarr;</a>
            </div>

            <!-- CARD 2 -->
            <div class="card">
                <span class="card-icon">⚙️</span>
                <h3 class="card-title">Backend Architecture</h3>
                <p class="card-text">
                    Designing robust APIs, scalable databases, and efficient 
                    server-side logic in Laravel, Node.js, or Python.
                </p>
                <a href="https://github.com/topics/nodejs-backend" target="_blank" class="card-link">Our Stack &rarr;</a>
            </div>

            <!-- CARD 3 -->
            <div class="card">
                <span class="card-icon">📱</span>
                <h3 class="card-title">Mobile Solutions</h3>
                <p class="card-text">
                    Building seamless cross-platform mobile experiences using 
                    React Native, Flutter, or native application development.
                </p>
                <a href="https://www.mobilesolutions.net/" target="_blank" class="card-link">View Portfolio &rarr;</a>
            </div>

            <!-- CARD 4 -->
            <div class="card">
                <span class="card-icon">☁️</span>
                <h3 class="card-title">DevOps & Cloud</h3>
                <p class="card-text">
                    Streamlining deployment pipelines with CI/CD and managing 
                    cloud infrastructure on AWS, Azure, or DigitalOcean.
                </p>
                <a href="https://roadmap.sh/devops/projects" target="_blank" class="card-link">Get a Quote &rarr;</a>
            </div>

        </div>
    </section>

</body>
</html>