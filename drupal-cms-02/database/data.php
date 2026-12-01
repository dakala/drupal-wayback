<?php

use Drupal\Core\File\FileExists;
use Drupal\media\Entity\Media;
use Drupal\node\Entity\Node;

// Match the other showcase sites by using Drupal's promoted-content listing
// as the home page.
// Only add the frontpage view (node's optional config) if the CMS didn't ship it;
// re-installing node's default config would overwrite settings the recipes changed.
if (!\Drupal::entityTypeManager()->getStorage('view')->load('frontpage')) {
  $node_optional = new \Drupal\Core\Config\FileStorage(\Drupal::service('extension.list.module')->getPath('node') . '/config/optional');
  \Drupal::entityTypeManager()->getStorage('view')
    ->createFromStorageRecord($node_optional->read('views.view.frontpage'))
    ->save();
}
\Drupal::configFactory()
  ->getEditable('system.site')
  ->set('page.front', '/node')
  ->save();

$node_storage = \Drupal::entityTypeManager()->getStorage('node');
$promoted_ids = $node_storage->getQuery()
  ->accessCheck(FALSE)
  ->condition('promote', 1)
  ->execute();
foreach ($node_storage->loadMultiple($promoted_ids) as $promoted_node) {
  $promoted_node->setPromoted(FALSE)->save();
}

$articles = [
  [
    'title' => 'How artificial intelligence is reshaping everyday life',
    'teaser' => 'Artificial intelligence has become an essential part of everyday life, seamlessly embedded in homes, workplaces, and public spaces. Smart assistants, powered by advanced natural language processing, understand context and intent, making interactions more intuitive and productive. AI-driven automation handles routine tasks, freeing people to focus on creativity and problem-solving.',
    'body' => <<<'HTML'
<p>Artificial intelligence has become an essential part of everyday life, seamlessly embedded in homes, workplaces, and public spaces. Smart assistants, powered by advanced natural language processing, understand context and intent, making interactions more intuitive and productive. AI-driven automation handles routine tasks, freeing people to focus on creativity and problem-solving.</p>

<p>In healthcare, AI systems analyze vast datasets to assist in diagnostics, personalize treatment plans, and predict outbreaks. Doctors and researchers rely on machine learning models to identify patterns that were previously undetectable, leading to earlier interventions and improved patient outcomes. AI-powered robots and virtual nurses provide support, especially in underserved areas.</p>

<p>Education has been transformed by adaptive learning platforms that tailor content to individual students' needs and learning styles. AI tutors offer real-time feedback, helping learners overcome challenges and stay motivated. Teachers use analytics to track progress and adjust their methods, ensuring that no student is left behind.</p>

<p>Businesses leverage AI for data-driven decision-making, customer service, and supply chain optimization. Predictive analytics help companies anticipate market trends, while chatbots and virtual agents provide instant support. AI also plays a crucial role in cybersecurity, detecting threats and responding to incidents faster than ever before.</p>

<p>As AI's influence grows, ethical considerations have become central to its development and deployment. Policymakers, technologists, and communities collaborate to address issues like bias, transparency, and privacy. The focus is on building trustworthy AI systems that respect human values, ensuring that technological progress benefits society as a whole.</p>
HTML,
  ],
  [
    'title' => 'The enduring magic of Glastonbury',
    'teaser' => "Glastonbury delivered another unforgettable chapter in the festival's storied history, drawing music lovers from around the globe to Somerset's iconic Worthy Farm. Each edition was marked by a diverse and electrifying lineup, with headline performances from both legendary acts and rising stars. The Pyramid Stage saw a triumphant return of classic rock icons, while the Other Stage pulsed with the energy of cutting-edge electronic and hip-hop artists, ensuring there was something for every musical taste.",
    'body' => <<<'HTML'
<p>Glastonbury delivered another unforgettable chapter in the festival's storied history, drawing music lovers from around the globe to Somerset's iconic Worthy Farm. Each edition was marked by a diverse and electrifying lineup, with headline performances from both legendary acts and rising stars. The Pyramid Stage saw a triumphant return of classic rock icons, while the Other Stage pulsed with the energy of cutting-edge electronic and hip-hop artists, ensuring there was something for every musical taste.</p>

<p>Beyond the music, Glastonbury continued its tradition of championing sustainability and community spirit. Festival organizers introduced new eco-friendly initiatives, including expanded recycling programs and innovative renewable energy solutions powering much of the site. Attendees embraced these efforts, making the festival one of the greenest yet.</p>

<p>Art installations and immersive experiences dotted the landscape, transforming fields into vibrant galleries and interactive playgrounds. Workshops, talks, and wellness activities offered festival-goers opportunities for reflection and connection, reinforcing Glastonbury's reputation as more than just a music festival—it is a celebration of creativity, activism, and togetherness.</p>

<p>As the sun set on another magical weekend, Glastonbury left attendees with lasting memories and a renewed sense of hope, proving once again why it remains the world's most beloved festival.</p>
HTML,
  ],
  [
    'title' => "Arsenal's return to the summit",
    'teaser' => "Arsenal's 2025/2026 Premier League triumph ended a 22-year wait and marked the culmination of a patient rebuilding project. A balanced squad, a clear tactical identity, and the maturity to handle pressure carried the club through a demanding campaign and restored the championship to north London.",
    'body' => "<p>Arsenal's 2025/2026 Premier League triumph ended a 22-year wait for the title and marked the culmination of a patient rebuilding project. Years of investment in young players, modern recruitment, and a clear footballing identity finally produced a side capable of sustaining a championship challenge from the opening weeks to the final run-in.</p>

<p>The team combined disciplined possession with aggressive pressing and a defence built to control matches rather than merely survive them. Established leaders guided a core of players who had developed together, while competition for places ensured that injuries and fixture congestion did not derail the campaign. Important victories against direct rivals strengthened belief inside the squad and convinced supporters that the long wait could truly end.</p>

<p>The title also reflected the relationship between the team and its supporters. The Emirates Stadium became an increasingly intense venue, with fans responding to a side that played with courage and resilience. Away support remained equally important during difficult stretches, helping the players recover from setbacks and maintain momentum when the pressure of the race was at its greatest.</p>

<p>Winning the league after more than two decades carried meaning beyond the trophy itself. It connected a new generation with the championship teams of the past while establishing a foundation for the future. Arsenal returned to the summit not through a single dramatic gamble, but through sustained planning, tactical evolution, and faith in a group that learned how to turn promise into achievement.</p>",
  ],
  [
    'title' => 'The global rise of Nollywood',
    'teaser' => "Nollywood has grown from a resourceful home-video industry into one of the world's most energetic centres of film and television. Its storytellers, actors, and producers have built a vast audience by reflecting Nigerian life while embracing streaming platforms, international partnerships, and a confident new generation of creative talent.",
    'body' => "<p>Nollywood has grown from a resourceful home-video industry into one of the world's most energetic centres of film and television. Early filmmakers worked with limited budgets, rapid production schedules, and direct distribution networks, yet they created stories that audiences recognised immediately. Family, ambition, faith, comedy, romance, and social change were presented through a distinctly Nigerian lens.</p>

<p>That closeness to its audience became the industry's greatest strength. Films circulated across Africa and throughout the diaspora, giving viewers characters, languages, and settings that had often been absent from imported entertainment. The industry created opportunities for thousands of actors, writers, technicians, designers, musicians, and entrepreneurs while demonstrating that popular culture could also be a major source of employment.</p>

<p>Digital production and streaming have expanded Nollywood's reach and raised expectations. Larger budgets, improved training, stronger cinematography, and international co-productions now sit alongside the fast-moving independent sector. Global platforms have made Nigerian films easier to discover, while festivals and cinemas have helped ambitious productions gain critical recognition as well as commercial success.</p>

<p>Nollywood's future will depend on stronger financing, copyright protection, infrastructure, and sustainable working conditions, but its creative influence is already undeniable. It has changed how Africa sees itself on screen and how international audiences encounter Nigerian culture. Most importantly, it continues to prove that local stories, told with confidence and imagination, can travel far beyond their place of origin.</p>",
  ],
  [
    'title' => "Poland's transformation into a European leader",
    'teaser' => "Since the fall of communism, Poland has transformed its economy, strengthened democratic institutions, and become an increasingly influential member of the European Union. Its experience shows how entrepreneurship, education, infrastructure, and integration with neighbouring markets can reshape a country within a generation.",
    'body' => "<p>Since the fall of communism, Poland has undergone one of Europe's most significant political and economic transformations. The transition from a centrally planned system was often difficult, but it released entrepreneurial energy and connected Polish businesses with international markets. New institutions, private investment, and a growing services sector gradually changed the structure of the economy.</p>

<p>Membership of the European Union accelerated that process. Investment in roads, railways, cities, universities, and digital infrastructure improved connections within the country and across its borders. Polish companies became important parts of European supply chains, while workers and students gained opportunities to build experience throughout the continent and bring skills, capital, and ideas home.</p>

<p>Poland's influence also reflects its population, strategic location, and commitment to regional security. Positioned between western Europe and the EU's eastern neighbours, it has become a central voice in debates about defence, energy, enlargement, and support for democratic partners. Warsaw's decisions increasingly shape European discussions rather than simply respond to them.</p>

<p>The transformation remains unfinished, and Poland continues to debate the quality of its institutions, public services, regional inequality, and the balance between national priorities and European cooperation. Even so, the distance travelled since communism is remarkable. Poland has emerged as a resilient economy and a leading European state whose choices will help define the Union's future.</p>",
  ],

];

$article_images = [
  ['file' => 'ai.jpg', 'alt' => 'A robotic hand reaching towards an artificial intelligence network'],
  ['file' => 'glastonbury.jpg', 'alt' => 'Aerial view of Glastonbury Festival at Worthy Farm'],
  ['file' => 'arsenal-champs-2026.jpg', 'alt' => 'Arsenal players celebrating with the Premier League trophy'],
  ['file' => 'nollywood.jpg', 'alt' => 'Nollywood sign and Nigerian flag on a sunlit hillside'],
  ['file' => 'poland-warsaw.jpg', 'alt' => 'Warsaw Old Town and Castle Square in Poland'],
];

$featured_images = [];
$image_directory = 'public://showcase-images';
\Drupal::service('file_system')->prepareDirectory(
  $image_directory,
  \Drupal\Core\File\FileSystemInterface::CREATE_DIRECTORY,
);
foreach ($article_images as $image) {
  $file = \Drupal::service('file.repository')->writeData(
    file_get_contents(DRUPAL_ROOT . '/showcase-images/' . $image['file']),
    'public://showcase-images/' . $image['file'],
    FileExists::Replace,
  );
  $media = Media::create([
    'bundle' => 'image',
    'name' => $image['alt'],
    'field_media_image' => [
      'target_id' => $file->id(),
      'alt' => $image['alt'],
    ],
    'status' => 1,
  ]);
  $media->save();
  $featured_images[] = ['id' => $media->id(), 'uuid' => $media->uuid()];
}

foreach ($articles as $index => $article) {
  $image = $article_images[$index];
  $article['body'] = '<drupal-media data-entity-type="media" data-entity-uuid="' . $featured_images[$index]['uuid'] . '" data-view-mode="default" alt="' . $image['alt'] . '"></drupal-media>' . $article['body'];
  $page = Node::create([
    'type' => 'page',
    'title' => $article['title'],
    'field_description' => $article['teaser'],
    'field_featured_image' => ['target_id' => $featured_images[$index]['id']],
    'field_content' => [
      'value' => $article['body'],
      'format' => 'content_format',
    ],
    'status' => 1,
    'promote' => 1,
    'moderation_state' => 'published',
    'created' => time() + $index,
  ]);
  $page->save();
}

echo 'Created ' . count($articles) . " nodes\n";
