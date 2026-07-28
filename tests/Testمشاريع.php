<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\مشاريع;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Mockery;

class Testمشاريع extends TestCase
{
    protected $project;

    public function setUp(): void
    {
        $this->project = Mockery::mock('Illuminate\Database\Eloquent\Model');
        $this->project->shouldReceive('all')->andReturn([
            ['id' => 1, 'name' => 'Project 1'],
            ['id' => 2, 'name' => 'Project 2'],
        ]);
        $this->project->shouldReceive('find')->andReturn($this->project);
        $this->project->shouldReceive('create')->andReturn($this->project);
        $this->project->shouldReceive('update')->andReturn($this->project);
        $this->project->shouldReceive('delete')->andReturn(true);
    }

    public function test_get_projects()
    {
        $response = Mockery::mock('Illuminate\Http\Response');
        $response->shouldReceive('json')->andReturn([
            ['id' => 1, 'name' => 'Project 1'],
            ['id' => 2, 'name' => 'Project 2'],
        ]);
        $this->project->shouldReceive('all')->andReturn([
            ['id' => 1, 'name' => 'Project 1'],
            ['id' => 2, 'name' => 'Project 2'],
        ]);
        $this->assertEquals($response->json(), $this->project->all());
    }

    public function test_create_project()
    {
        $request = Mockery::mock('Illuminate\Http\Request');
        $request->shouldReceive('input')->andReturn(['name' => 'Project 3']);
        $validator = Mockery::mock('Illuminate\Validation\Validator');
        $validator->shouldReceive('passes')->andReturn(true);
        $this->project->shouldReceive('create')->andReturn($this->project);
        $response = Mockery::mock('Illuminate\Http\Response');
        $response->shouldReceive('json')->andReturn(['message' => 'Project created successfully']);
        $this->assertEquals($response->json(), $this->project->create($request));
    }

    public function test_update_project()
    {
        $request = Mockery::mock('Illuminate\Http\Request');
        $request->shouldReceive('input')->andReturn(['name' => 'Project 1 Updated']);
        $validator = Mockery::mock('Illuminate\Validation\Validator');
        $validator->shouldReceive('passes')->andReturn(true);
        $this->project->shouldReceive('find')->andReturn($this->project);
        $this->project->shouldReceive('update')->andReturn($this->project);
        $response = Mockery::mock('Illuminate\Http\Response');
        $response->shouldReceive('json')->andReturn(['message' => 'Project updated successfully']);
        $this->assertEquals($response->json(), $this->project->update($request));
    }

    public function test_delete_project()
    {
        $this->project->shouldReceive('find')->andReturn($this->project);
        $this->project->shouldReceive('delete')->andReturn(true);
        $response = Mockery::mock('Illuminate\Http\Response');
        $response->shouldReceive('json')->andReturn(['message' => 'Project deleted successfully']);
        $this->assertEquals($response->json(), $this->project->delete());
    }
}



// routes/api.php

Route::get('/projects', 'ProjectController@index');
Route::post('/projects', 'ProjectController@store');
Route::put('/projects/{id}', 'ProjectController@update');
Route::delete('/projects/{id}', 'ProjectController@destroy');



// app/Http/Controllers/ProjectController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\مشاريع;

class ProjectController extends Controller
{
    public function index()
    {
        return المشاريع::all();
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $project = المشاريع::create($request->all());
        return response()->json(['message' => 'Project created successfully'], 201);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $project = المشاريع::find($id);
        $project->update($request->all());
        return response()->json(['message' => 'Project updated successfully']);
    }

    public function destroy($id)
    {
        $project = المشاريع::find($id);
        $project->delete();
        return response()->json(['message' => 'Project deleted successfully']);
    }
}