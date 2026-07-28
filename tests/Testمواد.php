<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MaterialsController;
use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testمواد extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MaterialsRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new MaterialsController($this->repository, $this->router);
    }

    public function testGetMaterials(): void
    {
        $materials = [
            new Materials('Material 1'),
            new Materials('Material 2'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($materials);

        $response = $this->controller->getMaterials();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($materials), $response->getContent());
    }

    public function testPostMaterials(): void
    {
        $material = new Materials('Material 3');
        $request = new Request([], [], ['material' => 'Material 3']);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($material);

        $response = $this->controller->postMaterials($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($material), $response->getContent());
    }

    public function testPutMaterials(): void
    {
        $material = new Materials('Material 3');
        $request = new Request([], [], ['material' => 'Material 3']);

        $this->repository->expects($this->once())
            ->method('update')
            ->with($material);

        $response = $this->controller->putMaterials($material, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($material), $response->getContent());
    }

    public function testDeleteMaterials(): void
    {
        $material = new Materials('Material 3');

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($material);

        $response = $this->controller->deleteMaterials($material);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\MaterialsController.php

namespace App\Controller;

use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class MaterialsController
{
    private $repository;
    private $router;

    public function __construct(MaterialsRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getMaterials(): Response
    {
        $materials = $this->repository->findAll();
        return new Response(json_encode($materials));
    }

    public function postMaterials(Request $request): Response
    {
        $material = new Materials($request->get('material'));
        $this->repository->save($material);
        return new Response(json_encode($material), Response::HTTP_CREATED);
    }

    public function putMaterials(Materials $material, Request $request): Response
    {
        $material->setName($request->get('material'));
        $this->repository->update($material);
        return new Response(json_encode($material));
    }

    public function deleteMaterials(Materials $material): Response
    {
        $this->repository->delete($material);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}