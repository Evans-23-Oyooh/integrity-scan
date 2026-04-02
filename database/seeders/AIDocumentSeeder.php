<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;

class AIDocumentSeeder extends Seeder
{
    public function run()
    {
        $documents = [
            [
                'title' => 'AI Generated Content Sample 1',
                'content' => "In today's rapidly evolving technological landscape, artificial intelligence has emerged as a transformative force across various industries. Organizations are increasingly leveraging machine learning algorithms to optimize their operations and enhance decision-making processes. Furthermore, the integration of AI-powered solutions has demonstrated significant potential in driving innovation and improving overall efficiency. It is important to note that these advancements require careful consideration of ethical implications and responsible implementation strategies.",
                'fingerprint' => hash('sha256', 'ai1')
            ],
            [
                'title' => 'AI Generated Content Sample 2',
                'content' => "The implementation of blockchain technology represents a paradigm shift in how organizations approach data security and transparency. Moreover, decentralized systems offer unprecedented opportunities for enhancing trust and accountability in digital transactions. It is worth mentioning that these innovations require substantial investment in infrastructure and expertise. Nevertheless, the potential benefits significantly outweigh the initial challenges associated with adoption.",
                'fingerprint' => hash('sha256', 'ai2')
            ],
            [
                'title' => 'AI Generated Content Sample 3',
                'content' => "Climate change mitigation strategies have become increasingly critical in contemporary environmental discourse. Consequently, governments and organizations worldwide are implementing comprehensive sustainability initiatives. Furthermore, renewable energy adoption has demonstrated remarkable growth trajectories in recent years. It is essential to recognize that collective action remains paramount in addressing these global challenges effectively.",
                'fingerprint' => hash('sha256', 'ai3')
            ],
            [
                'title' => 'AI Generated Content Sample 4',
                'content' => "Digital transformation initiatives are fundamentally reshaping business operations across sectors. Additionally, cloud computing infrastructure enables organizations to achieve unprecedented scalability and flexibility. Moreover, data analytics capabilities provide valuable insights for strategic decision-making processes. It should be noted that successful implementation requires comprehensive change management strategies and stakeholder engagement.",
                'fingerprint' => hash('sha256', 'ai4')
            ],
            [
                'title' => 'AI Generated Content Sample 5',
                'content' => "Educational technology platforms are revolutionizing traditional learning methodologies. Furthermore, personalized learning experiences enhance student engagement and academic outcomes. It is important to emphasize that these innovations require careful integration with existing pedagogical frameworks. Nevertheless, the potential for improving educational accessibility remains substantial and promising.",
                'fingerprint' => hash('sha256', 'ai5')
            ]
        ];

        foreach ($documents as $doc) {
            Document::create($doc);
        }

        $this->command->info('AI-generated sample documents added successfully!');
    }
}
