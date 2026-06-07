<?php
namespace ApplicationTest\Entity;

use PHPUnit\Framework\TestCase;
use Application\Entity\Comment;
use Application\Entity\Post;

class CommentTest extends TestCase
{
    private $comment;

    protected function setUp(): void
    {
        $this->comment = new Comment();
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->comment->getId());
        $this->comment->setId(10);
        $this->assertSame(10, $this->comment->getId());
    }

    public function testContentGetterSetter()
    {
        $this->assertNull($this->comment->getContent());
        $this->comment->setContent('Great article!');
        $this->assertSame('Great article!', $this->comment->getContent());
    }

    public function testAuthorGetterSetter()
    {
        $this->assertNull($this->comment->getAuthor());
        $this->comment->setAuthor('John Doe');
        $this->assertSame('John Doe', $this->comment->getAuthor());
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->comment->getDateCreated());
        $this->comment->setDateCreated('2024-03-10');
        $this->assertSame('2024-03-10', $this->comment->getDateCreated());
    }

    public function testDateCreatedCastsToString()
    {
        $this->comment->setDateCreated(12345);
        $this->assertSame('12345', $this->comment->getDateCreated());
    }

    public function testSetPostAlsoAddsCommentToPost()
    {
        $post = new Post();
        $this->comment->setPost($post);
        $this->assertSame($post, $this->comment->getPost());
        $this->assertCount(1, $post->getComments());
        $this->assertSame($this->comment, $post->getComments()[0]);
    }
}
