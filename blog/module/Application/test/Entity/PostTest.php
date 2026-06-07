<?php
namespace ApplicationTest\Entity;

use PHPUnit\Framework\TestCase;
use Application\Entity\Post;
use Application\Entity\Comment;
use Application\Entity\Tag;

class PostTest extends TestCase
{
    private $post;

    protected function setUp(): void
    {
        $this->post = new Post();
    }

    public function testConstructorInitializesCollections()
    {
        $this->assertCount(0, $this->post->getComments());
        $this->assertCount(0, $this->post->getTags());
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->post->getId());
        $this->post->setId(42);
        $this->assertSame(42, $this->post->getId());
    }

    public function testTitleGetterSetter()
    {
        $this->assertNull($this->post->getTitle());
        $this->post->setTitle('My First Post');
        $this->assertSame('My First Post', $this->post->getTitle());
    }

    public function testContentGetterSetter()
    {
        $this->assertNull($this->post->getContent());
        $this->post->setContent('Some body text');
        $this->assertSame('Some body text', $this->post->getContent());
    }

    public function testStatusGetterSetter()
    {
        $this->assertNull($this->post->getStatus());
        $this->post->setStatus(Post::STATUS_DRAFT);
        $this->assertSame(Post::STATUS_DRAFT, $this->post->getStatus());
        $this->post->setStatus(Post::STATUS_PUBLISHED);
        $this->assertSame(Post::STATUS_PUBLISHED, $this->post->getStatus());
    }

    public function testStatusConstants()
    {
        $this->assertSame(1, Post::STATUS_DRAFT);
        $this->assertSame(2, Post::STATUS_PUBLISHED);
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->post->getDateCreated());
        $this->post->setDateCreated('2024-01-15');
        $this->assertSame('2024-01-15', $this->post->getDateCreated());
    }

    public function testAddComment()
    {
        $comment = new Comment();
        $comment->setContent('Nice post!');
        $this->post->addComment($comment);
        $this->assertCount(1, $this->post->getComments());
    }

    public function testAddMultipleComments()
    {
        $comment1 = new Comment();
        $comment2 = new Comment();
        $this->post->addComment($comment1);
        $this->post->addComment($comment2);
        $this->assertCount(2, $this->post->getComments());
    }

    public function testAddTag()
    {
        $tag = new Tag();
        $tag->setName('php');
        $this->post->addTag($tag);
        $this->assertCount(1, $this->post->getTags());
    }

    public function testRemoveTagAssociation()
    {
        $tag = new Tag();
        $tag->setName('php');
        $this->post->addTag($tag);
        $this->assertCount(1, $this->post->getTags());
        $this->post->removeTagAssociation($tag);
        $this->assertCount(0, $this->post->getTags());
    }
}
