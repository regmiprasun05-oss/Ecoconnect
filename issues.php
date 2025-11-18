<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Environmental Issues</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 2px;
        }
.issue {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 20px;
            padding: 20px;
            border-radius: 10px;
        }

        .issue img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .issue h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .issues p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            text-align:left;
        }
        .issues h2{
            text-align: center;
        }

        /* Customize styles for different environmental issues */
        /* Example styles for one issue */
        #learn-more-button1, #learn-more-button2,#learn-more-button3,#learn-more-button4{
            background-color: transparent;
            color: green;
            border: 2px solid green;
            padding: 5px 13px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
            border-radius: 40px;
        }
        #learn-more-button1:hover {
            text-decoration: underline;
        }
        #learn-more-button2:hover {
            text-decoration: underline;
            }
        #learn-more-button3:hover{
             text-decoration: underline;
         }
         #learn-more-button4:hover {
            text-decoration: underline;
        }
        #extend1,#extend2,#extend3,#extend4{
            display: none;
            margin-top: 20px;
            font-size: 16px;
            line-height: 1.5;
        
            
        }
        #plastic{
            
            width: 50%;

        }
        #deforestation{
            width:50%;
        }
        #climate{
            width:50%;
        }
        #airpollution{
            width:80%;
        }



        /* Add styles for other issues as needed */

        /* Responsive design */
        @media (max-width: 768px) {
            .issue {
                margin: 10px;
                padding: 10px;
            }
            .issue h2 {
                font-size: 20px;
            }
            .issue p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="issues">
    <h2 style="color:green;">Environmental Issues</h2>

      <div class="issue-card">
        <h3>Climate Change</h3>
        <img src="Climate.png" alt="Climate Change" id="climate">
        <p id="short1">According to the 2020 edition of the Climate Risk Index by Germanwatch, Nepal ranked as the ninth most severely affected nation by climate-related disasters from 1999 to 2018.
            <p id="extend1">Climate change poses a significant challenge to Nepal, given its status as one of the most susceptible countries to climate-related impacts. Globally, Nepal ranks fourth in terms of vulnerability to climate change. The region experiences devastating floods in the Himalayan foothills, leading to landslides that result in the destruction of tens of thousands of homes, extensive farmlands, and vital transportation routes.</p>

            <button id="learn-more-button1" onclick="toggleDescription1()">Learn More</button>
        </div>
        


        <div class="issue-card">
        <h3>Deforestation</h3>
        <img src="deforstation.png" alt="Deforestation" id="deforestation">
        <p id="short2">From 2001 to 2022, Nepal lost 6.88 kha of tree cover from fires and 46.5 kha from all other drivers of loss.The world has been chopping down 10 million hectares of trees every year to make space to grow crops and livestock, and to produce materials such as paper.</p>
        <p id="extend2">Deforestation has long been a significant problem in Nepal, causing profound hardships for impoverished communities.In the past, Nepal boasted abundant forests, but due to the need for expanding urban areas, migration from the hills to the plains, increasing demand for timber, and heavy reliance on firewood as the primary energy source, less than 30% of the country's forest cover remains today. The relentless deforestation in Nepal has led to the loss of many human lives and wildlife. Despite the challenging weather conditions, approximately 70% of Nepal's population depends on agriculture for their livelihoods.</p>

        <button id="learn-more-button2" onclick="toggleDescription2()">Learn More</button>
    </div>
    
        <div class="issue-card">
        <h3>Air Pollution</h3>
        <img src="airpollution.png" alt="Air Pollution" id="airpollution">
        <p id="short3">According to the State of Global Air (SoGA) report, around 42,115 people die each year from illnesses related to air pollution in Nepal. Similarly around 3,500 children die each year due to water-borne diseases in Nepal (Department of Health Services, 2017)</p>
        <p id="extend3">The latest air pollution updates show that the major cities like Kathmandu, Patan, Bhaktapur, Dhankuta, Tulsipur and Pokhara all have critical air quality.Without a doubt, pollution has been affecting human lives and their environment in a negative way.Pollution damages every aspect of humans and the environment, such as health, economy and overall civilization of the people.So we can't build a civilized nation without first building a clean environment by managing the waste sustainably.</br>
        Pollution of rivers and water bodies due to untreated sewage, industrial effluents, and agricultural runoff is a growing concern. Contaminated water sources can lead to waterborne diseases and harm aquatic ecosystems.</p>

        <button id="learn-more-button3" onclick="toggleDescription3()">Learn More</button>
        </div>

    <div class="issue-card" id="plastic-pollution">
        <h3>Plastic pollution</h3>
        <img src="plastic.png" alt="Air Pollution" id="plastic">
        <p id="short4">Shockingly, National Geographic found that 91% of all plastic that has ever been made is not recycled, representing not only one of the biggest environmental problems of our lifetime, but another massive market failure. Considering that plastic takes 400 years to decompose, it will be many generations until it ceases to exist. There’s no telling what the irreversible effects of plastic pollution will have on the environment in the long run.</p>
        <p id="extend4">Nepal stands as one of the South Asian nations severely affected by large-scale environmental degradation, with plastic pollution emerging as a prominent concern. Nearly all plastic, originating predominantly from fossil fuels, contributes significantly to this issue. According to ICIMOD, Nepal produces a staggering 2.7 tons of plastic waste daily, leading to contamination of the country's streets, rivers, forests, and even the Himalayan trekking routes. These plastics are transported by Nepali rivers, eventually making their way into India's Ganges River, which then flows into the Bay of Bengal, disrupting global ocean ecosystems. Adding to the gravity of the situation, a single plastic bag can persist for over 500 years, presenting a lasting legacy - for better or worse - for future generations of Nepalis.</p>

<button id="learn-more-button4" onclick="toggleDescription4()">Learn More</button>
</div>
    <!-- Add more environmental issues with similar structures -->
    <script>
       function toggleDescription1() {
            var shortDescription = document.getElementById("short1");
            var extendedDescription = document.getElementById("extend1");
            var learnMoreButton1 = document.getElementById("learn-more-button1");

            if (extendedDescription.style.display === "none") {
              extendedDescription.style.display = "block";
                learnMoreButton1.innerHTML = "Show Less";
              }
              else{
                extendedDescription.style.display = "none";
                learnMoreButton1.innerHTML = "Learn More";
              }
            }
            function toggleDescription2() {
            var shortDescription = document.getElementById("short2");
            var extendedDescription = document.getElementById("extend2");
            var learnMoreButton2 = document.getElementById("learn-more-button2");

            if (extendedDescription.style.display === "none") {
                extendedDescription.style.display = "block";
                learnMoreButton2.innerHTML = "Show Less";
                } else {
                    extendedDescription.style.display = "none";
                learnMoreButton2.innerHTML = "Learn More";
            }
        }

        function toggleDescription3() {
            var shortDescription = document.getElementById("short3");
            var extendedDescription = document.getElementById("extend3");
            var learnMoreButton3 = document.getElementById("learn-more-button3");

            if (extendedDescription.style.display === "none") {
                extendedDescription.style.display = "block";
                learnMoreButton3.innerHTML = "Show Less";
                } else {
                    extendedDescription.style.display = "none";
                learnMoreButton3.innerHTML = "Learn More";
            }
        }
        function toggleDescription4() {
            var shortDescription = document.getElementById("short4");
            var extendedDescription = document.getElementById("extend4");
            var learnMoreButton4 = document.getElementById("learn-more-button4");

            if (extendedDescription.style.display === "none") {
                extendedDescription.style.display = "block";
                learnMoreButton4.innerHTML = "Show Less";
                } else {
                    extendedDescription.style.display = "none";
                learnMoreButton4.innerHTML = "Learn More";
            }
        }

function toggleDescription5() {
            var shortDescription = document.getElementById("short5");
            var extendedDescription = document.getElementById("extend5");
            var learnMoreButton5 = document.getElementById("learn-more-button5");

            if (extendedDescription.style.display === "none") {
                extendedDescription.style.display = "block";
                learnMoreButton4.innerHTML = "Show Less";
                } else {
                    extendedDescription.style.display = "none";
                learnMoreButton4.innerHTML = "Learn More";
            }
        }


    </script>
</body>
</html>






<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}

/* Create two equal columns that floats next to each other */
.column {
  float: left;
  width: 50%;
  padding: 10px;
  height: 100%; /* Should be removed. Only for demonstration */
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
</style>
</head>
<body>

<h2>Environmental issues</h2>

<div class="row">
  <div class="column" style="background-color:white;">
  <h2>Air Pollution</h2>
        <img src="airpollution.png" alt="Air Pollution" id="airpollution">
  </div>
  <div class="column" style="background-color:white;">
    <p id="short2">From 2001 to 2022, Nepal lost 6.88 kha of tree cover from fires and 46.5 kha from all other drivers of loss.The world has been chopping down 10 million hectares of trees every year to make space to grow crops and livestock, and to produce materials such as paper.Deforestation has long been a significant problem in Nepal, causing profound hardships for impoverished communities.In the past, Nepal boasted abundant forests, but due to the need for expanding urban areas, migration from the hills to the plains, increasing demand for timber, and heavy reliance on firewood as the primary energy source, less than 30% of the country's forest cover remains today. The relentless deforestation in Nepal has led to the loss of many human lives and wildlife. Despite the challenging weather conditions, approximately 70% of Nepal's population depends on agriculture for their livelihoods.</p>
        

        
  </div>
</div>

</body>
</html>
