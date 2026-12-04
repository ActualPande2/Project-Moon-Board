<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscussionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Thread::query()->exists()) {
            return;
        }

        $categoryIds = Category::query()->pluck('id', 'name');
        $tagIds = Tag::query()->pluck('id', 'name');
        $users = User::query()->orderBy('id')->get();

        if ($users->count() < 2 || $categoryIds->count() < 3 || $tagIds->isEmpty()) {
            throw new \RuntimeException('Seed communities, tags, and users before discussion content.');
        }

        $discussions = [
            [
                'category' => 'Limbus Company',
                'tag' => 'General Discussion',
                'title' => 'Which Canto stayed with you the longest?',
                'content' => 'I have been thinking about how each Canto changes the way its Sinner sees the City. Which story or character moment has stayed with you since you finished it?',
                'reply' => 'The quiet conversations between the major scenes usually land hardest for me. They make the next turn feel earned.',
                'follow_up' => 'Agreed. The small details make a second read feel completely different.',
            ],
            [
                'category' => 'Limbus Company',
                'tag' => 'Guide/Tips',
                'title' => 'What is your reliable Mirror Dungeon approach?',
                'content' => 'Share the team, E.G.O gifts, or route choices you return to when you want a steady run. I am especially interested in tips that do not depend on one rare unit.',
                'reply' => 'I pick a team with a clear damage type plan and avoid spreading upgrades across too many gifts early.',
                'follow_up' => 'Keeping the first few choices focused makes the later fights much less stressful.',
            ],
            [
                'category' => 'Limbus Company',
                'tag' => 'Question',
                'title' => 'How do you plan your resources for a new season?',
                'content' => 'I am trying to decide how much to save before the next banner and event. What is your usual balance between pulls, thread, and leveling materials?',
                'reply' => 'I keep a small reserve for event bonuses, then spend the rest only when I know which IDs fit my teams.',
                'follow_up' => 'That is a good rule. It is easier to build a team when the resources are not scattered.',
            ],
            [
                'category' => 'Limbus Company',
                'tag' => 'Theory',
                'title' => 'What do the recurring Golden Bough images suggest?',
                'content' => 'Several scenes frame the Boughs as both a route forward and a source of temptation. What connections have you noticed between the imagery and the Sinners’ arcs?',
                'reply' => 'I read them as milestones that reveal what each person is willing to leave behind, not just keys to the next place.',
                'follow_up' => 'That interpretation fits the repeated focus on memory and choice.',
            ],
            [
                'category' => 'Library of Ruina',
                'tag' => 'Game Content',
                'title' => 'Which floor realization changed your strategy?',
                'content' => 'The realizations pushed me to think about emotion levels and page economy differently. Which one forced you to rebuild your deck or approach?',
                'reply' => 'The fights that punish a single repeated plan made me start carrying a few flexible pages.',
                'follow_up' => 'Having one answer for an unusual mechanic saves a lot of resets.',
            ],
            [
                'category' => 'Library of Ruina',
                'tag' => 'Question',
                'title' => 'What is your favorite abnormality page combination?',
                'content' => 'I enjoy finding a page pairing that changes how a floor plays. Which combination do you like, and what makes it work for you?',
                'reply' => 'I like combinations that reward a clear rhythm rather than just adding another large number.',
                'follow_up' => 'Same here. A small engine that keeps working is more satisfying.',
            ],
            [
                'category' => 'Library of Ruina',
                'tag' => 'Lore',
                'title' => 'How did you read Angela’s final choice?',
                'content' => 'The ending left room for different reactions from the characters. What did Angela’s choice mean to you after seeing the full story?',
                'reply' => 'I saw it as a first honest decision made without someone else defining what she had to become.',
                'follow_up' => 'That makes the final scenes feel like a beginning instead of a clean resolution.',
            ],
            [
                'category' => 'Library of Ruina',
                'tag' => 'Guide/Tips',
                'title' => 'Tips for building a flexible first reception deck?',
                'content' => 'I am looking for general deck-building habits that stay useful through the receptions. What do you keep in mind when choosing pages and light recovery?',
                'reply' => 'I try to balance reliable light recovery with pages that can answer a specific threat.',
                'follow_up' => 'That balance has kept my decks from stalling in longer fights.',
            ],
            [
                'category' => 'Lobotomy Corporation',
                'tag' => 'General Discussion',
                'title' => 'Which day tested your facility the most?',
                'content' => 'Some days feel like a puzzle even when the agents are prepared. Which day took the most attempts for you, and what finally made the run click?',
                'reply' => 'The run improved once I stopped rushing and planned which departments would handle each task.',
                'follow_up' => 'A clear order helps more than trying to solve every problem at once.',
            ],
            [
                'category' => 'Lobotomy Corporation',
                'tag' => 'Guide/Tips',
                'title' => 'How do you keep tool abnormalities under control?',
                'content' => 'I am trying to make safer routines for tool use when the facility gets busy. What checks do you make before assigning an agent?',
                'reply' => 'I check the tool’s effect and the agent’s current state before each use, especially during ordeals.',
                'follow_up' => 'Writing down the risky tools near the control desk would help too.',
            ],
            [
                'category' => 'Lobotomy Corporation',
                'tag' => 'Theory',
                'title' => 'Which abnormality story surprised you most?',
                'content' => 'The observation logs can change how an abnormality first appears. Which story caught you off guard, and what detail made you reconsider it?',
                'reply' => 'The stories that sound simple at first and then reveal a more complicated motive stay with me.',
                'follow_up' => 'Those are the ones I revisit after the day ends.',
            ],
            [
                'category' => 'Lobotomy Corporation',
                'tag' => 'Question',
                'title' => 'What is your checklist before starting a new day?',
                'content' => 'I want a better routine for reviewing equipment, agent assignments, and known risks before the timer starts. What is on your checklist?',
                'reply' => 'I review the last day’s notes, check who is trained for each department, and prepare for the most dangerous known task.',
                'follow_up' => 'That keeps the opening minutes calmer and leaves room to react.',
            ],
        ];

        foreach ($discussions as $index => $discussion) {
            $author = $users->get($index % $users->count());
            $thread = $author->threads()->create([
                'category_id' => $categoryIds->get($discussion['category']),
                'title' => $discussion['title'],
                'content' => $discussion['content'],
            ]);

            $thread->tags()->sync([
                $tagIds->get($discussion['tag']) => ['is_primary' => true],
            ]);

            $firstReplyAuthor = $users->get(($index + 1) % $users->count());
            $firstReply = $firstReplyAuthor->replies()->create([
                'thread_id' => $thread->getKey(),
                'content' => $discussion['reply'],
            ]);

            $followUpAuthor = $users->get(($index + 2) % $users->count());
            $followUpAuthor->replies()->create([
                'thread_id' => $thread->getKey(),
                'parent_id' => $firstReply->getKey(),
                'content' => $discussion['follow_up'],
            ]);
        }
    }
}
