<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;

class PostTagController extends Controller
{
    //
    public function test() {
        // 1. បង្កើតទិន្នន័យសាកល្បង
        $post = Post::create([
            'title' => 'Laravel Tips', 
            'description' => 'រៀន Laravel ជាមួយគ្នា'
        ]);
        $tag1 = Tag::create(['name' => 'PHP']);
        $tag2 = Tag::create(['name' => 'Coding']);
        // 2. Attach (ដាក់ Tag ចូល Post)
        $post->tags()->attach([$tag1->id, $tag2->id]);
        // 3. បង្ហាញលទ្ធផល
        // Eager Loading ដើម្ប ី យក Tags មកជាមួយ
        $postWithTags = Post::with('tags')->find($post->id);

        return $postWithTags;
    }

    public function syncTags() {
        //យក​ Post ដំបូង
        $post = Post::first();
        // បង្កើត Tag ថ្មី
        $tag3 = Tag::create(['name' => 'News']);

        //យើងចង់ឲ្យ Post នេះមានតែ Tag 2 (Coding) និង Tag 3 (News)
        //Tag 1 (PHP) នឹងត្រូវដកចេញពី Post នេះ

        //សន្មតថា id គឺ 2 និង 3
        $post->tags()->sync([2, 3]);
        return Post::with('tags')->find($post->id);
    }
}
