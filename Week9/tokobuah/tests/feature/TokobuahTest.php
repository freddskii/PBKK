<?php

use App\Database\Seeds\DatabaseSeeder;
use App\Models\AuthModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class TokobuahTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;
    protected $seed      = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        helper(['url', 'form']);
    }

    public function testPublicPagesRender(): void
    {
        $this->get('/')->assertSee('Apel Malang');
        foreach (['about', 'contact', 'auth/login'] as $path) {
            $this->get($path)->assertOK();
        }
    }

    public function testEveryAdminPageRequiresLogin(): void
    {
        foreach (['admin', 'admin/products', 'admin/products/add', 'admin/setting'] as $path) {
            $this->withSession([])->get($path)->assertRedirectTo('/auth/login');
        }
    }

    public function testAdminPagesRenderAfterLogin(): void
    {
        $user    = $this->db->table('user')->get()->getRowArray();
        $product = $this->db->table('products')->get()->getRowArray();

        foreach (['admin', 'admin/products', 'admin/products/add', 'admin/products/edit/' . $product['product_id'], 'admin/setting'] as $path) {
            $this->withSession(['user_id' => $user['id']])->get($path)->assertOK();
        }
    }

    public function testLoginWorksWithUsernameOrEmailOnly(): void
    {
        $auth = model(AuthModel::class);
        $this->assertFalse($auth->login('admin', 'salah'));
        $this->assertFalse($auth->login('tidakada', 'admin123'));
        $this->assertTrue($auth->login('admin', 'admin123'));
        $this->assertTrue($auth->login('admin@tokobuah.test', 'admin123'));
    }
}
