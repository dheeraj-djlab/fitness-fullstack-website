<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>🧘 Yoga Module - FIT LAB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="yoga.css">
</head>
<body>
   <?php include 'header.php'; ?>

<div class="main-content">
    <section class="hero-section">
      <video autoplay muted loop id="bg-video">
        <img src="images/background.jpg" type="background">
        Your browser does not support the video tag.
      </video>
      <div class="hero-content">
        <h1>Discover Inner Peace with Yoga</h1>
        <p>Explore ancient practices adapted for modern life to enhance your physical and mental well-being.</p>
      </div>
    </section>


    <section class="section-wrapper">
        <h2>Types of Yoga</h2>

        <div class="yoga-types-scroller">
            <div class="scroller-track">
               
          
                <div class="yoga-type-card">
                <img src="images/vinyasa.jpg" alt="Vinyasa Yoga">
                <div class="type-caption">
                 <h3>Vinyasa Yoga</h3></div>
                   </div>
        
                <div class="yoga-type-card">
                <img src="images/power.jpg" alt="Power Yoga">
                <div class="type-caption">
                 <h3>Power Yoga</h3></div>
                </div>
 
                <div class="yoga-type-card">
                <img src="images/yin.jpg" alt="Yin Yoga">
                 <div class="type-caption">
                 <h3>Yin Yoga</h3></div>
                  </div>

                <div class="yoga-type-card">
               <img src="images/ashtanga.jpg" alt="Ashtanga Yoga">
               <div class="type-caption">
               <h3>Ashtanga Yoga</h3>
               </div>
               </div>

                <div class="yoga-type-card">
                 <img src="images/hata.jpg" alt="Hatha Yoga">
                 <div class="type-caption">
                 <h3>Hatha Yoga</h3></div>
                  </div>

                <div class="yoga-type-card">
                <img src="images/vinyasa.jpg" alt="Vinyasa Yoga">
               <div class="type-caption">
                <h3>Vinyasa Yoga</h3></div>
                 </div>

                <div class="yoga-type-card">
                 <img src="images/power.jpg" alt="Power Yoga">
                <div class="type-caption">
               <h3>Power Yoga</h3></div>
              </div>

                <div class="yoga-type-card">
               <img src="images/yin.jpg" alt="Yin Yoga">
              <div class="type-caption">
                <h3>Yin Yoga</h3>
                 </div>
               </div>

                <div class="yoga-type-card">
              <img src="images/ashtanga.jpg" alt="Ashtanga Yoga">
              <div class="type-caption">
             <h3>Ashtanga Yoga</h3></div>
            </div>
            </div>
        </div>
    </section>



    <section class="section-wrapper">
        <h2>Benefits of Regular Practice</h2>
        <div class="benefits">
          <div class="benefit-card">
          <h3>🤸‍♀️ Increased Flexibility</h3>
         <p>Yoga poses stretch your muscles, helping you move better and feel less stiff.</p>
         </div>

          <div class="benefit-card">
         <h3>💪 Builds Muscle Strength</h3>
       <p>Support your body weight in new ways, toning muscles across your entire body.</p>
      </div>
 
          <div class="benefit-card">
        <h3>🧘‍♀️ Promotes Mindfulness</h3>
        <p>Reduce stress and improve mental clarity through present-moment awareness.</p>
      </div>
 
          <div class="benefit-card">
        <h3>🚶‍♀️ Improved Posture</h3>
      <p>Strengthen your core and back, leading to better alignment and reduced pain.</p>
      </div>

          <div class="benefit-card">
        <h3>⚡️ Boosts Energy</h3>
      <p>Invigorate your body and mind, leaving you feeling more vibrant and energetic.</p>
       </div>

          <div class="benefit-card">
          <h3>😴 Better Sleep</h3>
       <p>A calming practice can regulate sleep patterns for more restful nights.</p>
       </div>
        </div>
    </section>



    <section class="section-wrapper">
        <h2>What Our Community Says</h2>
        <div class="testimonials-slider">
            <div class="testimonial-slide active">
           <div class="testimonial-card">
         <p>"Joining this yoga community has been a life-changing experience. The sense of community is incredible. I feel more centered, peaceful, and physically stronger than I have in years."</p>
          <h4>- Alex Johnson</h4>
          </div>
          </div>

            <div class="testimonial-slide">
           <div class="testimonial-card">
           <p>"The variety of classes and the supportive atmosphere here are simply amazing. I've grown so much in my practice, achieving poses I never thought possible. It feels less like a studio and more like a family."</p>
          <h4>- Maria Garcia</h4>
          </div>
         </div>

            <div class="testimonial-slide">
          <div class="testimonial-card">
        <p>"As someone with a demanding desk job, this yoga practice has been the perfect way to de-stress. The focus on breathwork has given me tools to manage anxiety both on and off the mat."</p>
        <h4>- David Chen</h4>
        </div>
       </div>
        </div>
    </section>



    <section class="section-wrapper">
        <h2>Meet Our Experts</h2>
        <div class="experts-section">
          <div class="expert-card">
            <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Yoga Expert 1">
            <h3>Elena Veda</h3>
            <p>With over 15 years of experience, Elena focuses on aligning body and mind through Hatha and Vinyasa flows, fostering inner peace and strength.</p>
          </div>

          <div class="expert-card">
            <img src="https://images.pexels.com/photos/1043473/pexels-photo-1043473.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Yoga Expert 2">
            <h3>Marcus Zen</h3>
            <p>Marcus is a certified Power Yoga instructor passionate about helping students build resilience, discipline, and physical power through dynamic sequences.</p>
          </div>

          <div class="expert-card">
            <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Yoga Expert 3">
            <h3>Sara Mindfulness</h3>
            <p>Sara specializes in restorative yoga and mindfulness meditation. Her classes are a sanctuary for deep relaxation, healing, and mental clarity.</p>
          </div>
        </div>
    </section>



    <section class="section-wrapper">
        <h2>Yoga Routine for Beginners</h2>
        <div class="routine-wrap">
          <table class="routine-table">
            <thead>
           <tr>
          <th>Time</th>
           <th>Pose/Acivity</th>
           <th>Duration</th>
           </tr>

          </thead>
            <tbody>
              <tr>
              <td>5:00AM</td>
            <td>Sun Salutation</td>
            <td>5 Minutes</td>
             </tr>

              <tr>
            <td>5:10AM</td>
            <td>BHUJANGASANA</td>
           <td>10 Minutes</td>
            </tr>

              <tr>
             <td>5:20AM</td>
             <td>DHANURASANA</td>
             <td>10 Minutes</td>
             </tr>

              <tr>
             <td>5:30AM</td>
             <td>VAJRASANA</td>
             <td>10 Minutes</td>
             </tr>

              <tr>
             <td>5:40AM</td>
            <td>MATYASANA</td>
             <td>10 Minutes</td>
           </tr>

             <tr>
             <td>5:50AM</td>
            <td>NATRAJASANA</td>
             <td>10 Minutes</td>
           </tr>

              <tr>
             <td>6:00AM</td>
            <td>SALaBHASANA</td>
             <td>10 Minutes</td>
           </tr>

           <tr>
             <td>6:10AM</td>
            <td>SARVANGASANA</td>
             <td>10 Minutes</td>
           </tr>

        <tr>
             <td>6:20AM</td>
            <td>TRIKONASANA</td>
             <td>10 Minutes</td>
           </tr>

         <tr>
             <td>6:30AM</td>
            <td>BADDHA KONASANA</td>
             <td>10 Minutes</td>
           </tr>

       <tr>
             <td>6:40AM</td>
            <td>GOMUKHASANASANA</td>
             <td>10 Minutes</td>
           </tr>


       <tr>
             <td>6:50AM</td>
            <td>Ending Sun Salutation</td>
             <td>5 Minutes</td>
           </tr>
            </tbody>
          </table>
        </div>
    </section>



    <section class="section-wrapper">
        <h2>Explore Yoga Poses</h2>
        <div class="gallery">
            
            <div class="asana" onclick="openPoseFromCard(this)" data-name="BHUJANGASANA" data-img="images/bhujansana.jpg" data-desc="Stretches legs, muscles around the knee, ankle joints, hips, groins, hamstrings, calves, shoulders, chest and spine." data-howto="
               <ol>
              <li>Lie down: Lie on your stomach with your legs extended, feet together, and your forehead resting on the floor.  </li>
              <li>Position your hands: Place your palms on the floor directly under your shoulders, with your elbows tucked close to your body. </li>
                <li>Lift your torso: On an inhale, press your palms into the floor and lift your head, chest, and abdomen off the ground. Keep your hips and lower body on the floor. </li>
              <li>Engage your muscles: Draw your shoulders back and down, away from your ears. Keep your legs and gluteal muscles engaged. </li>
             <li>Hold the pose: Breathe evenly for 5-10 breaths, gazing forward or slightly upward. Hold the pose: Breathe evenly for 5-10 breaths, gazing forward or slightly upward. </li>
              <li>Return to starting position: On an exhale, slowly lower your chest and head back to the floor. Relax and rest before repeating, if desired. </li>
             
               </ol>">
                <img src="images/bhujansana.jpg" alt="bhujangasana">
                <div class="asana-title">BHUJANGASANA</div>
                <div class="asana-description">Stretches legs, muscles around the knee, ankle joints, hips, groins, hamstrings, calves, shoulders, chest and spine.</div>
            </div>


            <div class="asana" onclick="openPoseFromCard(this)" data-name="dhanurasana" data-img="images/dhanurasana.jpg" data-desc="Increases flexibility, tones the abdomen, and strengthens the spine." data-howto="
           <ol>
           <li>Start position: Lie on your stomach with your legs together and your arms resting by your side. </li
          <li>Bend your knees: Bend your knees and bring your feet up behind you. </li>
        <li>Grasp your ankles: Reach back with your hands and grasp your ankles. If you cannot reach, you can use a strap around your ankles to extend your reach, says Yoga Journal.</li>
         <li>Inhale and lift: Inhale and lift your head, chest, and thighs off the floor. </li>
         <li>Hold: Gently kick your feet up towards your head while you lift your chest and thighs, creating the bow shape.</li>
        <li>Maintain the posture: Hold the pose for a few breaths, maintaining a steady gaze and relaxing your face.</li>
        <li>Exhale and release: Inhale as you slowly lower your body back to the starting position, then exhale and relax.</li>

        </ol>">
                <img src="images/dhanurasana.jpg" alt="DHANURASANA">
                <div class="asana-title">DHANURASANA</div>
                <div class="asana-description">Increases flexibility, tones the abdomen, and strengthens the spine.</div>
            </div>


            <div class="asana" onclick="openPoseFromCard(this)" data-name="VAJRASANA" data-img="images/vajrasana.jpg" data-desc="Stimulates the thyroid and parathyroid glands and normalizes their functions." data-howto="
            <ol>
         <li>Start in a long sitting position with your legs stretched straight in front of you. </li>
<li>Bend your right leg at the knee and place the foot under your right buttock. </li>
<li>Do the same for your left leg, placing it under your left buttock. </li>
<li>Adjust your feet so that your big toes are touching and your buttocks rest in the space between your heels. </li>
<li>Place your hands on your knees with your palms facing down. </li>
<li>Keep your back straight, aligning your trunk, neck, and head. </li>
<li>Close your eyes and breathe deeply. </li>
</ol>">
                <img src="images/vajrasana.jpg" alt="VAJRASANA">
                <div class="asana-title">VAJRASANA</div>
                <div class="asana-description">Stimulates the thyroid and parathyroid glands and normalizes their functions.</div>
            </div>













            <div class="asana" onclick="openPoseFromCard(this)" data-name="MATYASANA" data-img="images/matyasana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Lie down: Lie flat on your back with your feet together and your arms alongside your body.</li>
<li>Place hands: Place your hands underneath your hips with your palms facing down and bring your elbows in closer to your body.</li>
<li>Lift chest: On an inhale, press your forearms and elbows into the floor to lift your chest up. Avoid putting pressure on your neck.</li>
<li>Lower head: Gently lower your head backward until the crown touches the floor. </li>
<li>Arch your back: Keep your chest lifted and press your thighs and legs firmly into the floor to create a back arch.</li>
<li>Hold the pose: Breathe evenly for as long as you comfortably can, focusing on keeping the weight on your elbows and not your head.</li>
<li>Release: To release, lift your head, lower your chest and head back to the floor, and bring your hands back out to your sides before relaxing. </li>
</ol>">
                <img src="images/matyasana.jpg" alt="MATYASANA">
                <div class="asana-title">MATYASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>


            <div class="asana" onclick="openPoseFromCard(this)" data-name="NATARAJASANA" data-img="images/natarajasana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Start in a standing position: and shift your weight to one leg, keeping it slightly bent to stabilize the knee. 
</li>
<li>Lift your other leg: and bend the knee, reaching your hand back to grasp the top of the foot or ankle. </li>
<li>Engage your core: for stability and your gaze at a fixed point to help with balance. 0</li>
<li>Begin to lift the bent leg, kicking the foot into your hand to deepen the backbend. </li>
<li>Extend your other arm: forward or overhead, opening your chest and shoulder. </li>
<li>Hold the pose, focusing on your breath, before slowly releasing back to the starting position and repeating on the other side. </li>

</ol>">
                <img src="images/natarajasana.jpg" alt="NATARAJASANA">
                <div class="asana-title">NATARAJASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>

<div class="asana" onclick="openPoseFromCard(this)" data-name="SALABHASANA" data-img="images/salabhasana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Start in a prone position: Lie face down on the mat with your arms alongside your body and your palms facing down or up. For a variation, you can place your hands with palms facing down beneath your thighs</li>
<li>Engage your core: Inhale deeply.</li>
<li>Lift your body: As you exhale, lift your head, chest, and legs off the floor as high as you can. Keep your legs straight and your feet together, engaging your buttocks and thighs</li>
<li>Hold the pose: Hold the pose for five breaths, or longer as you build strength.</li>
<li>Return to the floor: Inhale as you slowly lower your body back to the starting position. </li>

</ol>">
                <img src="images/salabhasana.jpg" alt="SALABHASANA">
                <div class="asana-title">SALABHASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>

<div class="asana" onclick="openPoseFromCard(this)" data-name="SARVANGASANA" data-img="images/sarvangasana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Lie on your back with your legs together and arms by your side. </li>
<li>Inhale and lift your legs and hips, supporting your back with your hands as you do so. </li>
<li>Bring your hands to your back for support, with your elbows bent and palms facing upwards, tucking your chin towards your chest. </li>
<li>Walk your hands further up your back to bring your body as vertical as possible. </li>
<li>Adjust to bring your legs straight up, keeping your body in a straight line from your chest to your toes. </li>
<li>To come down, slowly release your hands from your back and lower your body vertebra by vertebra. </li>

</ol>">
                <img src="images/sarvangasana.jpg" alt="SARVANGASANA">
                <div class="asana-title">SARVANGASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>

<div class="asana" onclick="openPoseFromCard(this)" data-name="TRIKONASANA" data-img="images/trikonsana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Start standing: Stand with your feet wide apart, about three to three-and-a-half feet, with your legs straight. </li>
<li>Turn the foot: Rotate your right foot out 90 degrees and turn your left foot in slightly, about 45 degrees. </li>
<li>Raise your arms: Inhale and raise your arms out to the sides, palms facing down, until they are parallel to the floor. </li>
<li>Bend to the side: Exhale and bend your torso to the right, reaching your right hand down to your shin or ankle while keeping your legs straight. </li>
<li>Extend the top arm: Keep your left arm extended straight up, in line with your right arm. </li>
<li>Gaze upward: Turn your head to look at your left palm, keeping your neck and spine in a neutral position. </li>
<li>Hold the pose: Hold for 3 to 5 breaths, keeping your body in a straight line and your hips pressed forward. </li>
<li>Return to center: Inhale and slowly rise back up. Repeat the pose on the left side, and then bring your feet together. </li>
</ol>">
                <img src="images/trikonsana.jpg" alt="TRIKONASANA">
                <div class="asana-title">TRIKONASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>

<div class="asana" onclick="openPoseFromCard(this)" data-name="BADDHA KONASANA" data-img="images/baddha.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Sit on the floor with your legs extended. </li>
<li>Bend your knees and bring the soles of your feet together, letting your knees fall out to the sides. </li>
<li>Clasp your hands around your feet or ankles, keeping your back straight. 
</li>
<li>Gently press your knees toward the floor, without forcing them. </li>
<li>Hold the pose for 30–60 seconds, breathing deeply. 
</li>
<li>Slowly release the pose and extend your legs. </li>

</ol>">
                <img src="images/baddha.jpg" alt="BADDHA KONASANA">
                <div class="asana-title">BADDHA KONASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>

<div class="asana" onclick="openPoseFromCard(this)" data-name="GOMUKHASANA" data-img="images/gomukhasana.jpg" data-desc="An excellent back-strengthening asana that improves posture and flexibility." data-howto="
<ol>
<li>Sit with your legs extended. </li>
<li>Bend your right leg and place the foot near your left hip, then bend your left leg and place the foot near your right hip, stacking the left knee over the right knee. </li>
<li>If this is uncomfortable, you can bend your knees and place them on top of each other. </li>
<li>Raise your right arm straight up, bend your elbow, and let your hand fall behind your back. 
</li>
<li>Extend your left arm to the side, bend your elbow, and bring your hand up your back to try and clasp the fingers of your right hand. </li>
<li>If you cannot clasp your hands, use a towel or strap to bridge the gap. </li>
<li>Keep your back straight and repeat on the other side. </li>
</ol>">
                <img src="images/gomukhasana.jpg" alt="GOMUKHASANA">
                <div class="asana-title">GOMUKHASANA</div>
                <div class="asana-description">An excellent back-strengthening asana that improves posture and flexibility.</div>
            </div>
        </div>
    </section>
</div>

<!-- Modal for displaying pose details -->
<div id="poseModal">
  <div class="pose-inner">
    <div class="pose-media"><img id="poseImage" src="" alt="Yoga Pose"></div>
    <div class="pose-content">
      <h3 id="poseName"></h3>
      <p id="poseDesc"></p>
      <div id="poseHowTo"></div>
      <div class="timer-container">
        <div class="spiral-timer">
          <svg class="spiral-svg" viewBox="0 0 100 100">
            <circle class="spiral-track" cx="50" cy="50" r="45"></circle>
            <circle class="spiral-progress" cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="timer-label" id="timerLabel">1:00</div>
        </div>
      </div>
      <div class="controls">
          <button id="startPoseBtn" class="btn">Start Pose</button>
          <button id="closeModalBtn" class="btn btn-secondary">Back</button>
      </div>
    </div>
  </div>
</div>

<!-- Custom Message Box with OK button -->
<div id="customMessageBox">
    <div class="message-box-content">
        <p id="messageText"></p>
        <button id="messageOkBtn" class="btn">OK</button>
    </div>
</div>

<audio id="startAudio" src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" preload="auto"></audio>
<audio id="endAudio" src="https://actions.google.com/sounds/v1/cartoon/clang_and_wobble.ogg" preload="auto"></audio>

<?php include 'footer.php'; ?>

<script src="yoga.js"></script>
</body>
</html>


