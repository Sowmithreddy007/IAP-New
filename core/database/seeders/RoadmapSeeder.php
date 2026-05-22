<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Roadmap;

class RoadmapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $year1 = [
            'name' => 'Year 1: Foundations & Logic',
            'children' => [
                [
                    'name' => 'Programming Foundations',
                    'children' => [
                        ['name' => 'Understand Variables, Loops, Conditionals & Functions'],
                        ['name' => 'Solve basic algorithmic problems in Python or C'],
                        ['name' => 'Write clean, readable code using DRY principles']
                    ]
                ],
                [
                    'name' => 'AI Pair-Programming Basics',
                    'children' => [
                        ['name' => 'Leverage AI code assistants (Cursor/Copilots) as interactive tutors'],
                        ['name' => 'Formulating clear prompts to generate simple scripts & explain errors'],
                        ['name' => 'Developing dry-running and manual testing habits for AI-generated code'],
                        ['name' => 'Understanding model limitations, hallucinations, and academic integrity']
                    ]
                ],
                [
                    'name' => 'Computational Logic & Math',
                    'children' => [
                        ['name' => 'Boolean Algebra, Truth Tables & Logic Gates'],
                        ['name' => 'Set Theory, Relations & Functions'],
                        ['name' => 'Discrete Mathematics fundamentals']
                    ]
                ],
                [
                    'name' => 'Web Development Fundamentals',
                    'children' => [
                        ['name' => 'Semantic HTML5 structure & accessibility'],
                        ['name' => 'CSS layout techniques (Flexbox, CSS Grid)'],
                        ['name' => 'Tailwind CSS utility-first styling workflows'],
                        ['name' => 'Building and deploying responsive static landing pages']
                    ]
                ],
                [
                    'name' => 'Version Control & Tooling',
                    'children' => [
                        ['name' => 'Understand Git commits, branches, merges, and rebasing'],
                        ['name' => 'Publishing code repositories and managing profiles on GitHub'],
                        ['name' => 'Collaborating via pull requests and issue tracking']
                    ]
                ],
                [
                    'name' => 'Professional Communication',
                    'children' => [
                        ['name' => 'Optimizing LinkedIn profiles and resume drafting basics'],
                        ['name' => 'Active listening, written workplace etiquette, and presentations']
                    ]
                ]
            ]
        ];

        Roadmap::updateOrCreate(['year' => 1], [
            'title' => '1st Year Roadmap',
            'structure' => $year1
        ]);

        $year2 = [
            'name' => 'Year 2: Core Engineering & OOP',
            'children' => [
                [
                    'name' => 'Data Structures & Algorithms',
                    'children' => [
                        ['name' => 'Arrays, Linked Lists, Stacks, Queues, and Hash Maps'],
                        ['name' => 'Recursion, Sorting (Quick/Merge), and Binary Search'],
                        ['name' => 'Analyzing algorithms with Big-O space/time complexity']
                    ]
                ],
                [
                    'name' => 'Object-Oriented Programming',
                    'children' => [
                        ['name' => 'Classes, objects, constructors, and access modifiers'],
                        ['name' => 'Encapsulation, Inheritance, Polymorphism, and Abstraction'],
                        ['name' => 'Core OOP design principles in Java or C++']
                    ]
                ],
                [
                    'name' => 'Relational & Vector Databases',
                    'children' => [
                        ['name' => 'Database schema design and entity relationships (ERDs)'],
                        ['name' => 'Writing complex JOIN queries, subqueries, and aggregates in SQL'],
                        ['name' => 'Understand vector embeddings & mathematical distance representations'],
                        ['name' => 'Storing and querying vector data with Pinecone or ChromaDB']
                    ]
                ],
                [
                    'name' => 'APIs & Backend Architecture',
                    'children' => [
                        ['name' => 'HTTP protocols, request methods, and status codes'],
                        ['name' => 'Designing and documenting RESTful API endpoints'],
                        ['name' => 'Handling JSON payloads and stateless token-based auth']
                    ]
                ],
                [
                    'name' => 'Collaborative Coding & RAG',
                    'children' => [
                        ['name' => 'Participating in local/national hackathons and dev sprints'],
                        ['name' => 'Building simple semantic search & RAG prototypes with vector lookup'],
                        ['name' => 'Working in teams using feature branch workflows']
                    ]
                ]
            ]
        ];

        Roadmap::updateOrCreate(['year' => 2], [
            'title' => '2nd Year Roadmap',
            'structure' => $year2
        ]);

        $year3 = [
            'name' => 'Year 3: Advanced Frameworks & AI Integration',
            'children' => [
                [
                    'name' => 'Modern Web Frameworks',
                    'children' => [
                        ['name' => 'Building single-page applications with React or Vue'],
                        ['name' => 'Server-Side Rendering (SSR) using Next.js or Nuxt'],
                        ['name' => 'Building MVC architectures and routes using Laravel']
                    ]
                ],
                [
                    'name' => 'AI Agents & LLM Orchestration',
                    'children' => [
                        ['name' => 'Orchestrating multi-turn prompts and flows with LangChain or LlamaIndex'],
                        ['name' => 'Implementing Function Calling & Tool Use inside agent loops'],
                        ['name' => 'Managing LLM memory state, context windows, and token limits'],
                        ['name' => 'Integrating multi-modal APIs (Vision, Audio, TTS) into web apps']
                    ]
                ],
                [
                    'name' => 'Operating Systems & Networking',
                    'children' => [
                        ['name' => 'Processes, threads, scheduling, and memory allocation'],
                        ['name' => 'Writing Linux shell scripts and utilizing CLI utilities'],
                        ['name' => 'Understanding TCP/IP, DNS, routing, and sockets'],
                        ['name' => 'Securing traffic with HTTP/HTTPS, SSL/TLS certificates']
                    ]
                ],
                [
                    'name' => 'Internship & Portfolio Prep',
                    'children' => [
                        ['name' => 'Practicing medium-level LeetCode coding assessments'],
                        ['name' => 'Conducting mock technical and behavioral interviews'],
                        ['name' => 'Building production-grade full-stack portolios using LLM tools']
                    ]
                ]
            ]
        ];

        Roadmap::updateOrCreate(['year' => 3], [
            'title' => '3rd Year Roadmap',
            'structure' => $year3
        ]);

        $year4 = [
            'name' => 'Year 4: Production Scale & DevOps',
            'children' => [
                [
                    'name' => 'System Design & Scalability',
                    'children' => [
                        ['name' => 'Horizontal vs vertical scaling strategies'],
                        ['name' => 'Caching implementations using Redis or Memcached'],
                        ['name' => 'Decoupled systems with message queues (RabbitMQ/Kafka)'],
                        ['name' => 'Load balancing, reverse proxies, and rate limiting']
                    ]
                ],
                [
                    'name' => 'AI System Evaluation & Security',
                    'children' => [
                        ['name' => 'Setting up LLM evaluation frameworks (hallucination, accuracy, cost)'],
                        ['name' => 'Implementing input/output Guardrails & Prompt Injection security defenses'],
                        ['name' => 'Fine-tuning models on custom domain datasets & API optimization'],
                        ['name' => 'Caching LLM responses (GPTCache) to optimize latency and costs']
                    ]
                ],
                [
                    'name' => 'Cloud & Containerization',
                    'children' => [
                        ['name' => 'Containerizing applications using Docker and compose'],
                        ['name' => 'Understanding Kubernetes or ECS container orchestration'],
                        ['name' => 'Leveraging core cloud resources (AWS EC2, S3, RDS, Lambda)']
                    ]
                ],
                [
                    'name' => 'DevOps & CI/CD Pipelines',
                    'children' => [
                        ['name' => 'Automating code linting, building, and tests with GitHub Actions'],
                        ['name' => 'Continuous deployment pipelines to Vercel, Render, or AWS'],
                        ['name' => 'Setting up basic telemetry, logging, and error tracking']
                    ]
                ],
                [
                    'name' => 'Capstone Major Project',
                    'children' => [
                        ['name' => 'Drafting system architectural topology and DB schemas'],
                        ['name' => 'Building a multi-user application with authorization & agentic features'],
                        ['name' => 'Deploying to a public URL and conducting live client demonstrations']
                    ]
                ]
            ]
        ];

        Roadmap::updateOrCreate(['year' => 4], [
            'title' => '4th Year Roadmap',
            'structure' => $year4
        ]);
    }
}
