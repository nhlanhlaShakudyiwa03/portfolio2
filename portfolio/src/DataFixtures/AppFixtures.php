<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\Skill;
use App\Entity\Experience;
use App\Entity\Education;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $this->loadSkills($manager);
        $this->loadProjects($manager);
        $this->loadExperience($manager);
        $this->loadEducation($manager);

        $manager->flush();
    }

    private function loadSkills(ObjectManager $manager): void
    {
        $skillsData = [
            // Programming Languages
            ['Programming Languages', 'C/C++', 'Expert', 1],
            ['Programming Languages', 'Python', 'Expert', 2],
            ['Programming Languages', 'Java', 'Advanced', 3],
            ['Programming Languages', 'JavaScript/TypeScript', 'Advanced', 4],
            ['Programming Languages', 'PHP', 'Advanced', 5],
            ['Programming Languages', 'Assembly (ARM, x86)', 'Intermediate', 6],
            ['Programming Languages', 'VHDL/Verilog', 'Intermediate', 7],
            
            // Systems & Embedded
            ['Systems', 'Embedded Linux', 'Expert', 1],
            ['Systems', 'Real-time Systems', 'Expert', 2],
            ['Systems', 'Microcontroller Programming', 'Expert', 3],
            ['Systems', 'IoT Development', 'Advanced', 4],
            ['Systems', 'FPGA Design', 'Intermediate', 5],
            ['Systems', 'Network Protocols (TCP/IP, CAN, SPI, I2C)', 'Advanced', 6],
            
            // Frameworks & Tools
            ['Frameworks', 'Symfony', 'Advanced', 1],
            ['Frameworks', 'React/Vue.js', 'Advanced', 2],
            ['Frameworks', 'Django/Flask', 'Advanced', 3],
            ['Frameworks', 'Express.js', 'Intermediate', 4],
            ['Frameworks', 'Qt Framework', 'Intermediate', 5],
            
            // Tools & Technologies
            ['Tools', 'Git/Version Control', 'Expert', 1],
            ['Tools', 'Docker/Containerization', 'Advanced', 2],
            ['Tools', 'Linux System Administration', 'Advanced', 3],
            ['Tools', 'CI/CD Pipelines', 'Advanced', 4],
            ['Tools', 'Oscilloscope/Logic Analyzers', 'Advanced', 5],
            ['Tools', 'PCB Design (Altium, KiCad)', 'Intermediate', 6],
            
            // Databases
            ['Databases', 'PostgreSQL', 'Advanced', 1],
            ['Databases', 'MySQL', 'Advanced', 2],
            ['Databases', 'SQLite', 'Expert', 3],
            ['Databases', 'MongoDB', 'Intermediate', 4],
            ['Databases', 'Redis', 'Intermediate', 5],
        ];

        foreach ($skillsData as [$category, $name, $level, $order]) {
            $skill = new Skill();
            $skill->setCategory($category);
            $skill->setName($name);
            $skill->setLevel($level);
            $skill->setDisplayOrder($order);
            $manager->persist($skill);
        }
    }

    private function loadProjects(ObjectManager $manager): void
    {
        // Featured Project 1
        $project1 = new Project();
        $project1->setName('Smart IoT Security System');
        $project1->setDescription('Comprehensive home security system with facial recognition, motion detection, and remote monitoring capabilities.');
        $project1->setChallenge('Designing a cost-effective security system that combines computer vision, IoT connectivity, and real-time processing while maintaining low power consumption and high reliability.');
        $project1->setSolution('Developed an embedded Linux-based system using Raspberry Pi 4 with custom sensor integration. Implemented OpenCV for facial recognition, MQTT for device communication, and a responsive web dashboard for remote monitoring. Used edge computing to minimize cloud dependency and reduce latency.');
        $project1->setTechnologies('Python, OpenCV, MQTT, Raspberry Pi, React.js, WebSocket, SQLite, Docker');
        $project1->setStatus('Completed');
        $project1->setFeatured(true);
        $project1->setDisplayOrder(1);
        $project1->setStartDate(new \DateTime('2023-03-01'));
        $project1->setCompletionDate(new \DateTime('2023-08-15'));
        $project1->setTeamSize(3);
        $project1->setRole('Lead Systems Engineer & Backend Developer');
        $project1->setResults('Achieved 95% accuracy in facial recognition, 24/7 uptime with battery backup, and sub-second response times. System successfully deployed in 15+ homes with zero security breaches reported.');
        $project1->setLessonsLearned('Learned the importance of edge computing in IoT applications and gained expertise in optimizing computer vision algorithms for embedded systems. Privacy-first design proved crucial for user adoption.');
        $project1->setGithubLink('https://github.com/nhlanhla-shakudyiwa/iot-security-system');
        $manager->persist($project1);

        // Featured Project 2
        $project2 = new Project();
        $project2->setName('Industrial CAN Bus Monitor');
        $project2->setDescription('Real-time CAN bus monitoring and diagnostic tool for automotive and industrial applications with advanced filtering and analysis capabilities.');
        $project2->setChallenge('Developing a robust monitoring solution capable of handling high-frequency CAN messages (up to 1Mbps) while providing intuitive analysis tools for engineers to troubleshoot complex industrial systems.');
        $project2->setSolution('Built a multi-threaded C++ application with Qt GUI for cross-platform compatibility. Implemented custom CAN frame parsing, real-time data visualization, and automated anomaly detection using statistical analysis algorithms.');
        $project2->setTechnologies('C++, Qt Framework, CAN Protocol, SQLite, Statistical Analysis, Cross-platform Development');
        $project2->setStatus('Completed');
        $project2->setFeatured(true);
        $project2->setDisplayOrder(2);
        $project2->setStartDate(new \DateTime('2022-06-01'));
        $project2->setCompletionDate(new \DateTime('2023-01-30'));
        $project2->setTeamSize(2);
        $project2->setRole('Lead Developer & Protocol Specialist');
        $project2->setResults('Reduced system debugging time by 60% for industrial clients. Successfully processed over 10,000 CAN messages per second with 99.9% accuracy. Tool adopted by 5 automotive manufacturers for production testing.');
        $project2->setLessonsLearned('Gained deep understanding of automotive protocols and real-time system constraints. Learned the importance of user-centric design in technical tools.');
        $project2->setGithubLink('https://github.com/nhlanhla-shakudyiwa/can-bus-monitor');
        $manager->persist($project2);

        // Regular Project 1
        $project3 = new Project();
        $project3->setName('Web-Based Temperature Monitoring System');
        $project3->setDescription('Distributed temperature monitoring solution for server rooms and industrial facilities with email alerts and data logging.');
        $project3->setChallenge('Creating a scalable monitoring system that could handle multiple remote sensors while providing reliable alerting and historical data analysis.');
        $project3->setSolution('Developed a Symfony-based web application with REST API for sensor data collection. Implemented background job processing for email alerts and used PostgreSQL for efficient time-series data storage.');
        $project3->setTechnologies('Symfony, PHP, PostgreSQL, JavaScript, Bootstrap, Email Integration');
        $project3->setStatus('Completed');
        $project3->setFeatured(false);
        $project3->setDisplayOrder(3);
        $project3->setStartDate(new \DateTime('2022-01-15'));
        $project3->setCompletionDate(new \DateTime('2022-05-20'));
        $project3->setTeamSize(1);
        $project3->setRole('Full-Stack Developer');
        $project3->setResults('Successfully monitored 50+ locations with 99.5% uptime. Prevented 3 critical server overheating incidents through early warning system.');
        $project3->setLessonsLearned('Understood the importance of fault-tolerant design in critical monitoring systems. Gained experience with time-series database optimization.');
        $project3->setGithubLink('https://github.com/nhlanhla-shakudyiwa/temp-monitoring');
        $manager->persist($project3);

        // Regular Project 2
        $project4 = new Project();
        $project4->setName('Microcontroller-Based Data Logger');
        $project4->setDescription('Low-power data acquisition system for environmental monitoring with SD card storage and wireless connectivity.');
        $project4->setChallenge('Designing a battery-powered system capable of continuous operation for 6+ months while collecting accurate sensor data every minute.');
        $project4->setSolution('Implemented deep sleep modes and optimized sensor polling algorithms on STM32 microcontroller. Used LoRaWAN for long-range wireless communication and designed custom PCB for optimal power consumption.');
        $project4->setTechnologies('C, STM32, LoRaWAN, PCB Design, Power Optimization, Environmental Sensors');
        $project4->setStatus('Completed');
        $project4->setFeatured(false);
        $project4->setDisplayOrder(4);
        $project4->setStartDate(new \DateTime('2021-09-01'));
        $project4->setCompletionDate(new \DateTime('2022-02-28'));
        $project4->setTeamSize(2);
        $project4->setRole('Embedded Systems Developer');
        $project4->setResults('Achieved 8-month battery life with hourly data collection. Successfully deployed in 20 remote locations with 95% data integrity.');
        $project4->setLessonsLearned('Learned advanced power optimization techniques and wireless protocol implementation. Gained PCB design experience for production-ready hardware.');
        $project4->setGithubLink('https://github.com/nhlanhla-shakudyiwa/data-logger');
        $manager->persist($project4);
    }

    private function loadExperience(ObjectManager $manager): void
    {
        $exp1 = new Experience();
        $exp1->setTitle('Senior Systems Engineer');
        $exp1->setCompany('TechFlow Solutions');
        $exp1->setLocation('Johannesburg, South Africa');
        $exp1->setStartDate(new \DateTime('2022-03-01'));
        $exp1->setDescription('Lead embedded systems development for IoT and industrial automation projects. Architected scalable solutions combining hardware and software integration. Managed cross-functional teams and mentored junior developers in best practices for systems engineering.');
        $exp1->setTechnologies('C/C++, Python, Linux, IoT Protocols, PCB Design, System Architecture');
        $exp1->setDisplayOrder(1);
        $manager->persist($exp1);

        $exp2 = new Experience();
        $exp2->setTitle('Systems Developer');
        $exp2->setCompany('Industrial Automation Corp');
        $exp2->setLocation('Pretoria, South Africa');
        $exp2->setStartDate(new \DateTime('2020-06-01'));
        $exp2->setEndDate(new \DateTime('2022-02-28'));
        $exp2->setDescription('Developed control systems for manufacturing equipment and implemented monitoring solutions. Worked closely with hardware engineers to optimize system performance and reliability. Created diagnostic tools and automated testing frameworks.');
        $exp2->setTechnologies('C++, Qt, PLC Programming, CAN Bus, Industrial Protocols, Testing Frameworks');
        $exp2->setDisplayOrder(2);
        $manager->persist($exp2);

        $exp3 = new Experience();
        $exp3->setTitle('Junior Software Engineer');
        $exp3->setCompany('DataSys Engineering');
        $exp3->setLocation('Cape Town, South Africa');
        $exp3->setStartDate(new \DateTime('2019-01-15'));
        $exp3->setEndDate(new \DateTime('2020-05-31'));
        $exp3->setDescription('Contributed to embedded software development projects and gained experience in real-time systems programming. Participated in code reviews and learned industry best practices for software development lifecycle.');
        $exp3->setTechnologies('C, Assembly, RTOS, Debugging Tools, Version Control');
        $exp3->setDisplayOrder(3);
        $manager->persist($exp3);
    }

    private function loadEducation(ObjectManager $manager): void
    {
        $edu1 = new Education();
        $edu1->setDegree('Bachelor of Engineering in Computer Systems Engineering');
        $edu1->setInstitution('University of the Witwatersrand (Wits)');
        $edu1->setLocation('Johannesburg, South Africa');
        $edu1->setStartDate(new \DateTime('2015-02-01'));
        $edu1->setEndDate(new \DateTime('2018-11-30'));
        $edu1->setMajor('Computer Systems Engineering');
        $edu1->setGpa('3.7/4.0');
        $edu1->setDescription('Comprehensive engineering program covering embedded systems, digital signal processing, computer architecture, and control systems. Completed senior design project on autonomous navigation systems. Active member of IEEE student chapter and robotics society.');
        $edu1->setDisplayOrder(1);
        $manager->persist($edu1);

        $edu2 = new Education();
        $edu2->setDegree('Professional Certificate in IoT Systems');
        $edu2->setInstitution('University of Cape Town (Online)');
        $edu2->setLocation('Cape Town, South Africa');
        $edu2->setStartDate(new \DateTime('2021-06-01'));
        $edu2->setEndDate(new \DateTime('2021-12-15'));
        $edu2->setDescription('Advanced coursework in Internet of Things architecture, wireless protocols, edge computing, and cloud integration. Completed capstone project on smart city infrastructure monitoring.');
        $edu2->setDisplayOrder(2);
        $manager->persist($edu2);
    }
}