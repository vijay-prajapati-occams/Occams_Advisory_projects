<?php $title = "Occams | Ai";
$meta = "Occams | Ai";
$metakeyword = "";
include "header.php";
?>

<!-- Hero Section -->
<section class="hero-background lg:bg-center bg-right sm:px-10 px-5 lg:mt-25 mt-20 h-[72vh] flex items-center">
    <div class="container mx-auto">
        <h1 class="lg:text-[56px] sm:text-4xl text-2xl font-bold text-white text-center">
            AI Team at Occams AI
        </h1>


    </div>
</section>

<div class="spacing"></div>

<!-- Our Researchers Section -->
<section class="sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6">
                <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2 xl:mb-8 mb-5">
                    Our Team
                </h1>
            </div>

            <div class="col-span-12 lg:col-span-6"></div>
        </div>

        <div class="grid grid-cols-1  lg:grid-cols-2 md:gap-8 gap-6 justify-center items-center">
            <div>
                <p class='lg:text-[26px] md:text-lg sm:text-base text-sm text-black font-light'>
                    At Occams AI, our strength lies in the synergy of our team, deeply committed to realizing our
                    clients' objectives. We foster a culture of collaboration and innovation, actively seeking
                    individuals who are driven to leverage data and AI for solving complex problems and thrive in a
                    stimulating environment.
                </p>

                <p class='lg:text-[26px] md:text-lg sm:text-base text-sm mt-3 text-black font-light'>
                    We believe in empowering our team members, encouraging them to lead projects and significantly
                    contribute to AI advancements. Our commitment to excellence and innovation makes Occams AI a unique
                    place to grow your career.
                </p>

                <p class='lg:text-[26px] md:text-lg sm:text-base text-sm mt-3 text-black font-light'>
                    Join us and be part of a team that values your ideas and contributions, shaping the future of
                    artificial intelligence together.
                </p>
            </div>

            <img class="w-full h-auto" src="./assets/images/our-researchers.webp" alt="Our Researchers">
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Our Leaders Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <img src='./assets/images/our-team-watermark.png' class="xl:-mb-10 lg:-mb-7 md:-mb-5" alt='Leading Voices'>
    </div>
</section>

<section style="background-image: url('./assets/images/bg-primary.svg')"
    class="pb-12.5 bg-cover bg-center sm:px-10 px-5">
    <div class='container mx-auto lg:pt-20 pt-5 md:pt-10'>
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2">
            AI Experts
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:mt-8 mt-5">
            

            <div>
                <img src='./assets/images/vinay-singh.webp' alt='Vinay Singh' class='w-full h-auto
                    md:rounded-[20px] rounded-2xl'>

                <div class="p-5 flex justify-between gap-5">
                    <div>
                        <h4 class="lg:text-[26px] sm:text-xl text-lg font-bold text-black">
                            Vinay Singh Bisht
                        </h4>

                        <p class='lg:text-xl sm:text-lg text-[15px] font-normal text-[#474747]'>
                            Sr. Product Developer
                        </p>

                        <a href="#" data-member="vinay-singh-bisht"
                            onclick="return window.openTeamModal('vinay-singh-bisht', event);"
                            class="team-read-more text-[#F06B21] text-[16px] flex items-center gap-3 font-medium mt-4">
                            <span>Read More </span>
                            <img src="./assets/images/right-arrow.svg" alt="">
                        </a>
                    </div>

                    <a href='https://www.linkedin.com/in/vinay-singh-bisht-704385272/' target="_blank" class="h-12 w-12 
                        rounded-[10px] linear-background flex items-center justify-center shrink-0 shadow-primary 
                        hover:scale-[1.05] hover:shadow-primary transition-transform duration-300 linear-bg">
                        <img src="./assets/icons/read-more.svg" alt="Read More" class="w-8 h-8">
                    </a>
                </div>
            </div>

            <!-- <div>
                <img src='./assets/images/sunny-s.webp' alt='Sunny Shekhar' class='w-full h-auto
                    md:rounded-[20px] rounded-2xl'>

                <div class="p-5 flex justify-between gap-5">
                    <div>
                        <h4 class="lg:text-[26px] sm:text-xl text-lg font-bold text-black">
                            Sunny Shekhar
                        </h4>

                        <p class='lg:text-xl sm:text-lg text-[15px] font-normal text-[#474747]'>
                            Product Lead
                        </p>

                        <a href="#" data-member="sunny-shekhar"
                            onclick="return window.openTeamModal('sunny-shekhar', event);"
                            class="team-read-more text-[#F06B21] text-[16px] flex items-center gap-3 font-medium mt-4">
                            <span>Read More </span>
                            <img src="./assets/images/right-arrow.svg" alt="">
                        </a>
                    </div>

                    <a href='https://www.linkedin.com/in/sunny-s-bb1832272/' target="_blank" class="h-12 w-12 
                        rounded-[10px] linear-background flex items-center justify-center shrink-0 shadow-primary 
                        hover:scale-[1.05] hover:shadow-primary transition-transform duration-300 linear-bg">
                        <img src="./assets/icons/read-more.svg" alt="Read More" class="w-8 h-8">
                    </a>
                </div>
            </div> -->

        </div>
    </div>
</section>

<div id="teamModal" class="fixed inset-0 z-100 hidden bg-black/70 sm:p-5 p-2">
    <div class="relative h-full w-full flex items-center justify-center">
        <div id="teamModalOverlay" onclick="return window.closeTeamModal(event);" class="absolute inset-0"></div>

        <div id="teamModalPanel"
            class="relative w-full max-w-282 h-155 rounded-2xl bg-[#F5F5F5] overflow-hidden">
            <button id="teamModalClose" onclick="return window.closeTeamModal(event);" type="button"
                class="absolute right-4 top-4 z-10 text-4xl leading-none cursor-pointer">
                &times;
            </button>

            <div id="teamModalBody" class="h-full">
                <div class="grid h-full grid-cols-1 lg:grid-cols-[36%_64%]">
                <div class="bg-[#0988C1] p-6 sm:p-8 flex flex-col justify-start">
                    <div class="rounded-[30px] overflow-hidden">
                        <img id="teamModalImage" src="./assets/images/om-sharma.webp" alt="Team Member"
                            class="w-full h-auto">
                    </div>

                    <a id="teamModalLinkedin" href="#" target="_blank"
                        class="mt-8 flex items-center justify-between text-white text-[16px] sm:text-[20px] leading-[1.1]">
                        <span class="font-light">Follow on LinkedIn</span>
                        <span
                            class="h-16 w-16 rounded-2xl linear-background flex items-center justify-center shrink-0 shadow-primary">
                            <img src="./assets/icons/read-more.svg" alt="LinkedIn" class="w-10 h-10">
                        </span>
                    </a>
                </div>

                <div id="teamModalContent" class="h-full overflow-y-auto p-6 sm:p-8 lg:p-10">
                    <h2 id="teamModalName" class="text-[26px] font-bold text-black"></h2>
                    <p id="teamModalRole" class="text-[20px] text-[#474747] mt-2"></p>
                    <div id="teamModalBio" class="text-[18px] leading-[1.35] text-[#303030] mt-8 space-y-6"></div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<!-- How We Think About Intelligence Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2">
            How We Think About Intelligence
        </h1>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5 lg:mt-10 sm:mt-8 mt-6">
            <div class="relative md:rounded-[30px] rounded-3xl justify-center orange-radial-secondary 
                flex flex-col lg:p-10 p-6">
                <img src="./assets/images/academy.svg" class="absolute right-0 top-0 h-[90%]" alt="Academy">

                <p class='lg:text-[24px] md:text-xl text-lg text-black font-light'>
                    We publish clear, grounded writing on AI adoption, responsible intelligence, and real-world
                    applications. Our work focuses on what organizations need to know, not what trends demand.
                </p>

                <a href='insights' class="rounded-[5px] h-12 flex items-center font-medium cursor-pointer
                    px-5 text-white bg-[#F06B25] w-52 justify-center shadow-primary sm:w-max text-base 
                    hover:shadow-primary transition-transform duration-300 hover:scale-[1.05] linear-bg mt-5">
                    Browse All Insights
                </a>
            </div>

            <div class="relative md:rounded-[30px] rounded-3xl orange-radial-secondary flex gap-6 lg:p-10 p-6">
                <img src="./assets/images/field-guide-bg.svg" alt="Field Guide"
                    class="absolute top-0 right-8 sm:flex hidden h-[90%]">

                <div class="relative z-10 grid grid-cols-1 sm:grid-cols-[220px_1fr] gap-6">
                    <img src="./assets/images/field-guide-who-we-are.webp" alt="Field Guide" class="w-full object-cover rounded-[30px]">

                    <div>
                        <h1 class="lg:text-3xl md:text-2xl sm:text-xl text-lg font-extrabold text-black xl:mt-2">
                            We envision GenAI helping us reimagine entire business workflows.
                        </h1>

                        <p class="lg:text-[26px] sm:text-2xl text-xl font-medium text-black mt-4">
                            Anupam Satyasheel
                        </p>
                        <p class="lg:text-[22px] sm:text-xl text-base font-light text-black mt-1">
                            Founder and Group CEO
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Build Real Outcomes For Real Businesses Section -->
<section class="sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="relative linear-background-secondary md:py-16 sm:py-10 py-10 rounded-t-4xl md:px-15 px-8">
            <div class='flex md:flex-row flex-col md:gap-4 gap-2 items-start'>
                <img src='./assets/icons/diamond_white.svg' class='lg:h-9 h-8' alt='Diamond Icon'>

                <h1 class="lg:text-4xl sm:text-3xl text-xl font-bold text-white">
                    If your organization is tired of AI that looks <br class="lg:flex hidden">
                    impressive but delivers uncertainty
                </h1>
            </div>

            <div class='md:ml-12.5 flex sm:flex-row flex-col md:gap-4 gap-2.5 mt-5'>
                <a href='https://calendly.com/d/cyjn-9q3-y8t/occams-ai-qualification-strategy-call' target="_blank" class="rounded-[5px] h-12 flex items-center font-medium cursor-pointer px-5 text-white 
                    sm:w-auto w-48 bg-[#F06B25] justify-center shadow-primary text-base hover:shadow-primary 
                    transition-transform duration-300 hover:scale-[1.05] linear-bg relative z-20">
                    Speak With Us
                </a>
            </div>

            <img src='./assets/images/build-real-outcomes.svg' alt='Build Real Outcomes'
                class="lg:w-94 w-105 absolute right-0 top-0">
        </div>
    </div>
</section>

<style>
    body.team-modal-open {
        position: fixed;
        width: 100%;
        overflow: hidden;
    }

    .hero-background {
        background-image: url('./assets/images/our-researchers-page-banner.webp');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .spacing {
        padding: 50px 0px;
    }

    #teamModalBody {
        min-height: 100%;
    }

    #teamModalPanel {
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-y;
    }

    #teamModalPanel::-webkit-scrollbar {
        width: 10px;
    }

    #teamModalPanel::-webkit-scrollbar-track {
        background: #E4E4E7;
        border-radius: 9999px;
    }

    #teamModalPanel::-webkit-scrollbar-thumb {
        background: #F06B21;
        border-radius: 9999px;
    }

    #teamModalContent {
        height: auto;
        overflow: visible;
    }

    #teamModalPanel {
        scrollbar-color: #F06B21 #E4E4E7;
    }

    @media (max-width: 1023px) {
        #teamModal {
            overflow: hidden;
        }

        #teamModal .grid {
            min-height: 0;
        }

        #teamModalPanel {
            max-width: 100%;
            height: calc(100dvh - 16px);
            min-height: 0;
            max-height: calc(100dvh - 16px);
            overflow-y: auto;
        }

        #teamModalBody {
            min-height: 100%;
        }

        #teamModalName {
            font-size: 30px;
            line-height: 1.15;
        }

        #teamModalRole {
            font-size: 24px;
            line-height: 1.2;
        }

        #teamModalBio {
            margin-top: 28px;
            font-size: 18px;
            line-height: 1.5;
        }

        #teamModalClose {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 42px;
            height: 42px;
            font-size: 34px;
            line-height: 36px;
            border-radius: 9999px;
            background: rgba(245, 245, 245, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    @media (max-width: 767px) {
        #teamModal {
            padding: 8px;
        }

        #teamModalPanel {
            max-height: calc(100dvh - 16px);
            border-radius: 16px;
        }

        #teamModal .grid {
            display: block;
            min-height: 0;
        }

        /* #teamModalBody {
            padding-top: 14px;
        } */

        #teamModalContent {
            padding: 20px;
        }

        #teamModalName {
            font-size: 26px;
            line-height: 1.15;
        }

        #teamModalRole {
            font-size: 20px;
            line-height: 1.2;
        }

        #teamModalBio {
            margin-top: 24px;
            font-size: 16px;
            line-height: 1.5;
        }

        #teamModalLinkedin {
            margin-top: 20px;
            font-size: 16px;
        }

        #teamModalLinkedin span.h-16.w-16 {
            width: 52px;
            height: 52px;
            border-radius: 12px;
        }

        #teamModalLinkedin img.w-10.h-10 {
            width: 30px;
            height: 30px;
        }

        #teamModalClose {
            top: 10px;
            right: 10px;
            width: 38px;
            height: 38px;
            font-size: 30px;
            line-height: 30px;
        }
    }
</style>

<script>
    (function () {
        let lockedScrollY = 0;
        let modalWheelBound = false;

        const teamMembers = {
            
            "vinay-singh-bisht": {
                name: "Vinay Singh Bisht",
                role: "Sr. Product Developer",
                image: "./assets/images/vinay-singh.webp",
                linkedin: "https://www.linkedin.com/in/vinay-singh-bisht-704385272/",
                bio: [
                    "With over 15 years of expertise in IT architecture, Vinay leads the technical development of Occams' core AI suite.",
                    "He spearheads the engineering for Incubation AI and CFOInsights, focusing on advanced AI modeling and intuitive financial reporting dashboards.",
                    "A specialist in DevOps and robust backend infrastructure, Vinay is the architect behind TaxVantage and Equipay, delivering secure, high-precision solutions that streamline complex business and payment workflows."
                ]
            },
            
        };

        function getModalNodes() {
            const modal = document.getElementById('teamModal');
            const panelNode = document.getElementById('teamModalPanel');
            const bodyNode = document.getElementById('teamModalBody');
            const contentNode = document.getElementById('teamModalContent');
            const nameNode = document.getElementById('teamModalName');
            const roleNode = document.getElementById('teamModalRole');
            const imageNode = document.getElementById('teamModalImage');
            const bioNode = document.getElementById('teamModalBio');
            const linkedinNode = document.getElementById('teamModalLinkedin');

            return {
                modal: modal,
                panelNode: panelNode,
                bodyNode: bodyNode,
                contentNode: contentNode,
                nameNode: nameNode,
                roleNode: roleNode,
                imageNode: imageNode,
                bioNode: bioNode,
                linkedinNode: linkedinNode
            };
        }

        function openModal(memberKey) {
            const member = teamMembers[memberKey];
            const nodes = getModalNodes();
            if (!member || !nodes.modal || !nodes.nameNode || !nodes.roleNode || !nodes.imageNode || !nodes.bioNode || !nodes.linkedinNode) {
                return;
            }

            nodes.nameNode.textContent = member.name;
            nodes.roleNode.textContent = member.role;
            nodes.imageNode.src = member.image;
            nodes.imageNode.alt = member.name;
            nodes.linkedinNode.href = member.linkedin;
            nodes.bioNode.innerHTML = member.bio.map(function (paragraph) {
                return '<p>' + paragraph + '</p>';
            }).join('');
            if (nodes.panelNode) nodes.panelNode.scrollTop = 0;
            if (nodes.bodyNode) nodes.bodyNode.scrollTop = 0;
            if (nodes.contentNode) nodes.contentNode.scrollTop = 0;

            nodes.modal.classList.remove('hidden');

            lockedScrollY = window.scrollY || window.pageYOffset || 0;
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
            document.body.classList.add('team-modal-open');
            document.body.style.top = '-' + lockedScrollY + 'px';

            if (!modalWheelBound && nodes.modal) {
                nodes.modal.addEventListener('wheel', function (event) {
                    const currentNodes = getModalNodes();
                    if (!currentNodes.modal || currentNodes.modal.classList.contains('hidden') || !currentNodes.panelNode) {
                        return;
                    }

                    const panel = currentNodes.panelNode;
                    const canScroll = panel.scrollHeight > panel.clientHeight;
                    if (!canScroll) {
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();
                    panel.scrollTop += event.deltaY;
                }, { passive: false });
                modalWheelBound = true;
            }
        }

        function closeModal() {
            const nodes = getModalNodes();
            if (!nodes.modal) {
                return false;
            }

            nodes.modal.classList.add('hidden');

            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            document.body.classList.remove('team-modal-open');
            document.body.style.top = '';
            window.scrollTo(0, lockedScrollY);
            return true;
        }

        window.openTeamModal = function (memberKey, event) {
            if (event) event.preventDefault();
            openModal(memberKey);
            return false;
        };

        window.closeTeamModal = function (event) {
            if (event) event.preventDefault();
            closeModal();
            return false;
        };

        document.addEventListener('click', function (event) {
            const trigger = event.target.closest('.team-read-more');
            if (!trigger) return;

            event.preventDefault();
            openModal(trigger.dataset.member);
        });

        document.addEventListener('keydown', function (event) {
            const nodes = getModalNodes();
            if (event.key === 'Escape' && nodes.modal && !nodes.modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>

<?php
include 'footer.php';
?>
