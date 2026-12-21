  <style>
      .values-section {
          padding: 50px 40px;
          border-radius: 24px;
          border: 1px solid #E8E8ED;
          background: radial-gradient(91.5% 69.17% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
          overflow: hidden;
      }

      .values-text {
          color: #171717;
      }

      .logo-area {
          position: relative;
      }

      .logo-img {
          width: 100%;
          display: block;
      }

      .logo-hotspot {
          position: absolute;
          top: 0;
          height: 100%;
          cursor: pointer;
          z-index: 2;
          touch-action: manipulation;
      }

      .hot-o {
          left: 0%;
          width: 23%;
      }

      .hot-c1 {
          left: 24%;
          width: 14%;
      }

      .hot-c2 {
          left: 39%;
          width: 14%;
      }

      .hot-a {
          left: 53%;
          width: 15%;
      }

      .hot-m {
          left: 68%;
          width: 20%;
      }

      .hot-s {
          left: 88%;
          width: 12%;
      }

      .progress-line {
          width: 257px;
          height: 8px;
          background: #D9D9D9;
          border-radius: 10px;
          overflow: hidden;
      }

      .progress-fill {
          width: 0%;
          height: 100%;
          background: #F16A21;
          border-radius: 20px;
          animation: fillProgress 5s linear forwards;
      }

      .progress-fill.restart {
          animation: none;
          width: 0%;
      }

      @keyframes fillProgress {
          from {
              width: 0%;
          }

          to {
              width: 100%;
          }
      }

      .value-content {
          opacity: 1;
          transition: opacity 0.3s ease;
      }

      .value-content.hide {
          opacity: 0;
      }

      #valueDesc {
          color: #6E7689;
      }

      .value-icon-img {
          width: 45px;
          height: 45px;
          object-fit: contain;
          display: block;
          transition: opacity 0.32s ease, transform 0.32s ease;
      }

      .value-list {
          list-style: none;
          padding: 0;
          margin: 0;
      }

      .value-list li {
          /* padding: 10px 0;
          border-bottom: 1px solid #BAE8FC;
          color: #2F3A4F; */

          position: relative;
          padding: 10px 0px 10px 24px;
          border-bottom: 1px solid #BAE8FC;
          color: #2F3A4F;
      }

      .value-list li:last-child {
          border-bottom: 0;
      }

      .value-list li::before {
          /* content: "✓";
          color: #F36B32;
          margin-right: 10px; */

          content: "✓";
          color: #F36B32;
          /* margin-right: 10px; */
          position: absolute;
          left: 0px;
      }

      .preload-images {
          position: absolute;
          width: 0;
          height: 0;
          overflow: hidden;
          opacity: 0;
          pointer-events: none;
      }

      @media(max-width: 768px) {
          .values-section {
              padding: 35px 22px;
          }

          .progress-line {
              width: 230px;
          }

          .logo-hotspot.active::after {
              inset: -2px;
              border-width: 2px;
              border-radius: 16px;
          }
      }
  </style>


  <div class="preload-images">
      <img src="./assets/images/2026/about/ownership.png" alt="">
      <img src="./assets/images/2026/about/clarity.png" alt="">
      <img src="./assets/images/2026/about/clarity.png" alt="">
      <img src="./assets/images/2026/about/accountability.png" alt="">
      <img src="./assets/images/2026/about/mastery.png" alt="">
      <img src="./assets/images/2026/about/service.png" alt="">
  </div>

  <section class="container my-4" id="our-values">
      <div class="values-section">
          <div class="row justify-content-center">
              <div class="col-lg-10">

                  <h3 class="text-black headline-h3">Our Values</h3>

                  <p class="values-text body-small">
                      Six values spell our name because a firm must live inside the words it selects; a discipline that
                      constrains us is worth more than a slogan that flatters us. We do not treat feeling as the
                      opposite of rigor, but as the place rigor begins, ensuring every value travels the same
                      distance: from feel, to think, to do. These are not abstract aspirations, but standards of conduct
                      governing our decisions, collaboration, and obligations to those who entrust us with their
                      companies, capital, and commitments. Ultimately, a value that does not become conduct is not a
                      value, and we expect to be measured by our behavior rather than our language.
                  </p>

                  <div class="logo-area my-4">
                      <img src="./assets/images/2026/about/ownership.png" class="logo-img" id="logoImage" alt="Ownership">

                      <div class="logo-hotspot hot-o active" data-key="o"></div>
                      <div class="logo-hotspot hot-c1" data-key="c1"></div>
                      <div class="logo-hotspot hot-c2" data-key="c2"></div>
                      <div class="logo-hotspot hot-a" data-key="a"></div>
                      <div class="logo-hotspot hot-m" data-key="m"></div>
                      <div class="logo-hotspot hot-s" data-key="s"></div>
                  </div>

                  <div class="progress-line mx-auto mb-4">
                      <div class="progress-fill"></div>
                  </div>

                  <div class="value-content" id="valueContent">
                      <div class="d-flex mb-3 gap-3">
                          <div class="value-icon" id="valueIcon">
                              <img src="./assets/images/2026/icons/ownership.svg" class="value-icon-img"
                                  alt="Ownership">
                          </div>

                          <div>
                              <h5 id="valueTitle" class="headline-h5 mb-0">Ownership</h5>
                              <p id="valueDesc" class="body-text mb-0">
                                  The assumption of full responsibility for a result undertaking voluntarily and held
                                  personally.
                              </p>
                          </div>
                      </div>

                      <ul class="value-list" id="valueList">
                          <li><b>FEEL Ownership</b> - The outcome is ours before it is assigned.</li>
                          <li><b>THINK Outcome</b> - We judge our work by what it changes, not by what it requires us to
                              produce.</li>
                          <li><b>DO Output</b> - We deliver results that can be measured, and we accept being measured
                              by them in full view.</li>
                      </ul>
                  </div>

              </div>
          </div>
      </div>
  </section>

  <script>
      const data = {
          o: {
              logo: "./assets/images/2026/about/ownership.png",
              icon: "./assets/images/2026/icons/ownership.svg",
              title: "Ownership",
              desc: "The assumption of full responsibility for a result undertaking voluntarily and held personally.",
              list: [
                  "<b>FEEL Ownership</b> - The outcome is ours before it is assigned.",
                  "<b>THINK Outcome</b> - We judge our work by what it changes, not by what it requires us to produce.",
                  "<b>DO Output</b> - We deliver results that can be measured, and we accept being measured by them in full view."
              ]
          },
          c1: {
              logo: "./assets/images/2026/about/clarity.png",
              icon: "./assets/images/2026/icons/Clarity.svg",
              title: "Clarity",
              desc: "The practice of perceiving reality before deciding what to do about it, without the stories that postpone difficult decisions.",
              list: [
                  "<b>FEEL Clarity</b> - We begin by naming what is actually happening.",
                  "<b>THINK Curiosity</b> - We pursue the mechanism beneath the symptom and the question concealed within the question.",
                  "<b>DO Candor</b> - We say the true thing, plainly, to the person who needs to hear it, and we say it while it can still be of use."
              ]
          },
          c2: {
              logo: "./assets/images/2026/about/clarity.png",
              icon: "./assets/images/2026/icons/Commitment.svg",
              title: "Commitment",
              desc: "Sustained dedication to the people we serve and the clients we serve alongside, established through repetition rather than declaration.",
              list: [
                  "<b>FEEL Commitment</b> - Ours is the kind that we hold on inconvenient, unglamourous days, including those when no one would notice its absence.",
                  "<b>THINK Consideration</b> - Before we act and before we speak, we weigh where it will land: on the client, the colleague, and the community.",
                  "<b>DO Communication</b> - Commitment makes itself visible as communication that is tight, timely, and transparent. Because silence is never neutral."
              ]
          },
          a: {
              logo: "./assets/images/2026/about/accountability.png",
              icon: "./assets/images/2026/icons/Appreciation.svg",
              title: "Appreciation",
              desc: "The posture that makes mutual gain visible where others perceive only contest. It is also the more intelligent stance, because cynicism flatters the one who holds it and returns nothing of value to anyone.",
              list: [
                  "<b>FEEL Appreciation</b> - We practice gratitude deliberately, as a discipline rather than a mood, until it displaces the reflexive search for fault that comes easily to people.",
                  "<b>THINK Anticipation</b> - We convert appreciation into foresight, rendering the future with enough precision to turn possibility into a goal.",
                  "<b>DO Action</b> - We move without waiting to be asked, because initiative is a form of respect for the opportunity in front of us."
              ]
          },
          m: {
              logo: "./assets/images/2026/about/mastery.png",
              icon: "./assets/images/2026/icons/mindfulness.svg",
              title: "Mindfulness",
              desc: "The discipline of governing attention, the scarcest resource an institution possesses. It places deliberate choice between event and response, refusing to surrender that interval to impulse.",
              list: [
                  "<b>FEEL Mindfulness</b> - Between the event and our response there is a space, narrow but real, and into that space we place a deliberate choice.",
                  "<b>THINK Measure</b> - We take careful measure of where our attention is spent. Urgency announces itself loudly, and importance tends to wait quietly.",
                  "<b>DO Method</b> - We work to a deliberate method rather than to the mood of the day. Method is how excellence becomes repeatable."
              ]
          },
          s: {
              logo: "./assets/images/2026/about/service.png",
              icon: "./assets/images/2026/icons/Standards.svg",
              title: "Standards",
              desc: "Standards begin as the refusal to let merely adequate work carry our name. They reject inherited assumptions, complacent habits, and the quiet institutional lesson that whatever is tolerated will eventually be taught. Standards move from felt refusal to first-principles reasoning to disciplined simplification.",
              list: [
                  "<b>FEEL Standards</b> - A standard begins as a refusal before it becomes a policy. We choose discomfort with good enough, because comfort is the first concession in a retreat from excellence.",
                  "<b>THINK Seeking</b> - We seek the root cause, the simpler explanation, and the opportunity no one has yet claimed, beneath the first answer.",
                  "<b>DO Simplifying</b> - Every deliverable must clear three tests, taken strictly in order: first effective, then efficient, then elegant."
              ]
          }
      };

      Object.values(data).forEach(item => {
          const img = new Image();
          img.fetchPriority = "high";
          img.src = item.logo;

          const iconImg = new Image();
          iconImg.src = item.icon;
      });

      const tabs = document.querySelectorAll(".logo-hotspot");
      const progressFill = document.querySelector(".progress-fill");
      const logoImage = document.getElementById("logoImage");

      const content = document.getElementById("valueContent");
      const icon = document.getElementById("valueIcon");
      const title = document.getElementById("valueTitle");
      const desc = document.getElementById("valueDesc");
      const list = document.getElementById("valueList");

      let currentIndex = 0;
      let autoTimer = null;
      let contentTimer = null;
      let hoverTimer = null;

      function restartProgress() {
          progressFill.classList.add("restart");
          requestAnimationFrame(() => {
              requestAnimationFrame(() => {
                  progressFill.classList.remove("restart");
              });
          });
      }

      function startAutoSlide() {
          clearTimeout(autoTimer);
          autoTimer = setTimeout(() => {
              let nextIndex = currentIndex + 1;
              if (nextIndex >= tabs.length) nextIndex = 0;
              updateValue(nextIndex);
          }, 5000);
      }

      function swapLogo(src, alt) {
          logoImage.src = src;
          logoImage.alt = alt;
      }

      function updateValue(index) {
          if (index === currentIndex) {
              clearTimeout(autoTimer);
              restartProgress();
              startAutoSlide();
              return;
          }

          clearTimeout(autoTimer);
          clearTimeout(contentTimer);

          currentIndex = index;

          tabs.forEach(item => item.classList.remove("active"));
          tabs[index].classList.add("active");

          restartProgress();

          const key = tabs[index].dataset.key;
          const item = data[key];

          swapLogo(item.logo, item.title);

          // Fade out content, swap DOM at opacity 0, fade back in — no positional movement
          content.classList.add("hide");
          contentTimer = setTimeout(() => {
              icon.innerHTML = `<img src="${item.icon}" alt="${item.title}" class="value-icon-img">`;
              title.innerHTML = item.title;
              desc.innerHTML = item.desc;
              list.innerHTML = item.list.map(text => `<li>${text}</li>`).join("");

              requestAnimationFrame(() => {
                  requestAnimationFrame(() => {
                      content.classList.remove("hide");
                  });
              });

              startAutoSlide();
          }, 600);
      }

      tabs.forEach((tab, index) => {
          tab.addEventListener("mouseenter", () => {
              clearTimeout(hoverTimer);
              hoverTimer = setTimeout(() => {
                  updateValue(index);
              }, 120);
          });

          tab.addEventListener("click", () => {
              clearTimeout(hoverTimer);
              updateValue(index);
          });
      });

      restartProgress();
      startAutoSlide();
  </script>
