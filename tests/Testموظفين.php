<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\EmployeeController;
use App\Repository\EmployeeRepository;
use App\Entity\Employee;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\Query\QueryException;

class Testموظفين extends TestCase
{
    private $employeeController;
    private $employeeRepository;
    private $employee;

    protected function setUp(): void
    {
        $this->employee = new Employee();
        $this->employee->setId(1);
        $this->employee->setName('John Doe');
        $this->employee->setEmail('john.doe@example.com');

        $this->employeeRepository = $this->createMock(EmployeeRepository::class);
        $this->employeeRepository
            ->method('findAll')
            ->willReturn([$this->employee]);

        $this->employeeController = new EmployeeController($this->employeeRepository);
    }

    public function testGetEmployees()
    {
        $response = $this->employeeController->getEmployees();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertCount(1, $response->getContent());
    }

    public function testGetEmployee()
    {
        $response = $this->employeeController->getEmployee(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($this->employee->getName(), $response->getContent()->getName());
    }

    public function testGetEmployeeNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->employeeController->getEmployee(2);
    }

    public function testCreateEmployee()
    {
        $request = new Request();
        $request->request->set('name', 'Jane Doe');
        $request->request->set('email', 'jane.doe@example.com');

        $response = $this->employeeController->createEmployee($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('Jane Doe', $response->getContent()->getName());
    }

    public function testUpdateEmployee()
    {
        $request = new Request();
        $request->request->set('name', 'John Doe Updated');
        $request->request->set('email', 'john.doe.updated@example.com');

        $response = $this->employeeController->updateEmployee(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('John Doe Updated', $response->getContent()->getName());
    }

    public function testUpdateEmployeeNotFound()
    {
        $request = new Request();
        $request->request->set('name', 'John Doe Updated');
        $request->request->set('email', 'john.doe.updated@example.com');

        $this->expectException(NotFoundHttpException::class);
        $this->employeeController->updateEmployee(2, $request);
    }

    public function testDeleteEmployee()
    {
        $response = $this->employeeController->deleteEmployee(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteEmployeeNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->employeeController->deleteEmployee(2);
    }
}



// EmployeeController.php

namespace App\Controller;

use App\Repository\EmployeeRepository;
use App\Entity\Employee;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EmployeeController
{
    private $employeeRepository;

    public function __construct(EmployeeRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function getEmployees()
    {
        return new Response(json_encode($this->employeeRepository->findAll()));
    }

    public function getEmployee($id)
    {
        $employee = $this->employeeRepository->find($id);
        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }
        return new Response(json_encode($employee));
    }

    public function createEmployee(Request $request)
    {
        $employee = new Employee();
        $employee->setName($request->request->get('name'));
        $employee->setEmail($request->request->get('email'));
        $this->employeeRepository->save($employee);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateEmployee($id, Request $request)
    {
        $employee = $this->employeeRepository->find($id);
        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }
        $employee->setName($request->request->get('name'));
        $employee->setEmail($request->request->get('email'));
        $this->employeeRepository->save($employee);
        return new Response(json_encode($employee));
    }

    public function deleteEmployee($id)
    {
        $employee = $this->employeeRepository->find($id);
        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }
        $this->employeeRepository->remove($employee);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// EmployeeRepository.php

namespace App\Repository;

use App\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;

class EmployeeRepository
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function findAll()
    {
        return $this->entityManager->getRepository(Employee::class)->findAll();
    }

    public function find($id)
    {
        return $this->entityManager->getRepository(Employee::class)->find($id);
    }

    public function save(Employee $employee)
    {
        $this->entityManager->persist($employee);
        $this->entityManager->flush();
    }

    public function remove(Employee $employee)
    {
        $this->entityManager->remove($employee);
        $this->entityManager->flush();
    }
}