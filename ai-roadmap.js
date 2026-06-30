async function generateRoadmap(){

  const course = document.getElementById("courseInput").value.trim();
  const knowledge = document.getElementById("knowledgeLevel").value;
  const time = document.getElementById("timeInput").value;
  const speed = document.getElementById("speedInput").value;

  if(!course){
    alert("Enter course name");
    return;
  }

  const box = document.getElementById("roadmapBox");
  box.innerHTML = "⏳ Generating roadmap... Please wait";

  try {

    const controller = new AbortController();
    setTimeout(() => controller.abort(), 90000);

    // ✅ CORRECT PATH
    const res = await fetch("ai.php",{
      method: "POST",
      headers: { "Content-Type":"application/json" },
      body: JSON.stringify({course,knowledge,time,speed}),
      signal: controller.signal
    });

    const rawText = await res.text();
    console.log("RAW RESPONSE:", rawText);

    if(!res.ok){
      throw new Error("Server error");
    }

    // Parse PHP JSON
    let data;
    try{
      data = JSON.parse(rawText);
    }catch{
      throw new Error("PHP did not return JSON");
    }

    if(!data.response){
      throw new Error("Missing response key");
    }

    // ✅ EXTRACT JSON FROM AI RESPONSE
    let roadmap;
    try{

      if(typeof data.response === "string"){

        const match = data.response.match(/\{[\s\S]*\}/);

        if(!match){
          throw new Error();
        }

        roadmap = JSON.parse(match[0]);

      } else {

        roadmap = data.response;

      }

    }catch{
      throw new Error("AI returned invalid JSON");
    }

    if(!roadmap.weeks){
      throw new Error("Invalid roadmap structure");
    }

    // Build HTML
    let html = `<h3 class="roadmap-title">${roadmap.course} Roadmap</h3>
<div class="timeline-track">`;


    roadmap.weeks.forEach((week,index)=>{
  html += `
  <div class="timeline-item">
    <div class="dot"></div>
    <h4>${week.title}</h4>
    <div class="timeline-content">
  `;


      week.lessons.forEach(l=>{
        html += `
          <div class="lesson">
            <b>${l.title}</b><br>
            <a href="${l.youtube}" target="_blank">▶ YouTube</a> |
            <a href="${l.practice}" target="_blank">Practice</a>
          </div>`;
      });

      html += `
    </div>
  </div>
`;
    });
    html += `</div>`;


    box.innerHTML = html;

    // Save roadmap silently
    fetch("save_roadmap.php",{
      method:"POST",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify(roadmap)
    });

  } catch (err) {

    console.error("ROADMAP ERROR:", err.message);

    box.innerHTML = `
      ❌ ${err.message}<br>
      Try again.
    `;
  }
}
