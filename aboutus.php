<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style>
        
body {
    margin: 0px;
    padding: 0px;
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
}


.header {
    background-color: green;
    color: white;
    text-align: center;
    padding: 10px 0;
}



/* Container Styles */
.container {
    max-width: 100%;
    height:100%;
    margin: 0 auto;
    padding: 20px;
}


.team-member {
    display: flex;
    flex-wrap: wrap;
    margin-top: 20px;
}

.team-member img {
    width: 100px;
    height: 100px;
    
    margin-right: 20px;
}

.team-member-details {
    flex: 1;
}

.team-member-name {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
}



/* Footer Styles */
footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px 0;
    width:100%;
}


@media screen and (max-width: 768px) {
    
    .container {
        padding: 10px;
    }

    .team-member img {
        
        width: 50px; 
        height: 50px; 
    }

    .team-member-details {
        flex: 1;
    }

    .team-member-name {
        font-size: 20px;
    }

    .team-member-role {
        font-size: 15px;
    }

    
}


    </style>
</head>
<body>
    <div class="header">
        <h1>About Us</h1>
    </div>

    <div class="container">
    
         <div class="intro">   
            <p>Welcome to EcoConnect, your trusted source for all things environmentally conscious and sustainable living. We are passionate about fostering a greener, healthier planet for current and future generations.</br> At EcoConnect, our mission is crystal clear: to inspire, educate, and empower individuals and communities worldwide to make eco-friendly choices that reduce their environmental footprint. We believe that every small action has the potential to make a significant impact on our planet.</p>

            <h2>Our Goal</h2>
            <p>EcoConnect was born out of a shared passion for preserving our natural world. Our purpose is to connect people from all walks of life who share a common goal: to protect and nurture the environment. We aim to make sustainable living accessible, enjoyable, and rewarding for everyone.</p>
            <ul>
                <li><b>Raise Awareness:</b> We aim to raise awareness about environmental issues and provide up-to-date information on climate change, conservation, and sustainable practices.</li>
                <li><b>Sustainable Living:</b> We're committed to promoting sustainable living by sharing practical tips, guides, and resources on eco-friendly living, from reducing waste to adopting renewable energy solutions.</li>
                <li><b>Community Building:</b> We strive to build a strong and supportive community of environmentally conscious individuals who can share ideas, experiences, and support one another on their eco-journey.</li>
            </ul>


        </div>
            
            <div class="team">
                <h2>Our Team</h2>
                <p>Meet the dedicated individuals who make up our core team:</p>
                <div class="team-member">
                <img src="barsha.jpg" alt="Team Member 1">
                <div class="team-member-details">
                    <div class="team-member-name">Barsha Basnet</div>
                    <p>Barsha is the driving force behind our project.As the project lead,she overseas the overall direction and coordination of tasks.Her strong organizational skills and leadership abilities have been instrumental in keeping our team on track.</p>
                </div>
            </div>

            <div class="team-member">
                <img src="swikriti.jpg" alt="Team Member 2">
                <div class="team-member-details">   
                 <div class="team-member-name">Swikriti Belbase</div> 
                    <p>Swikriti's curiosity and research skills have been invaluable. She's responsible for gathering and organizing the information needed for our project. Swikriti also contributes to content creation, ensuring that our project materials are informative and engaging.</p>
                
            </div>

            <div class="team-member">       
                <img src="prasun.jpg" alt="Team Member 3">
                <div class="team-member-details">
                    <div class="team-member-name">Prasun Regmi</div>
                    <p>Prasun brings creativity and flair to our project. As the design and multimedia specialist, he's responsible for creating visuals, graphics, and presentations that make our project visually appealing and impactful.</p>
                </div>
            </div>
    
    <div class="contact">
        <h2>Contact Us</h2>
        <p>we'd love to hear from you! if you have any question,suggestions,or inquiries,please don't hesitate to reach out:
            <ul>
                <li><b>Email</b>:EcoConnect111@gmail.com</li>
                <li><b>Phone</b>:9844367466</li>
            </ul></p>

    </div>
    </div>

    <footer>
        &copy; 2023 EcoConnect. All rights reserved.
    </footer>
</body>
</html>
