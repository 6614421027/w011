<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * หน้าแรก: แสดงรายชื่อโครงงานทั้งหมด
     */
    public function index()
    {
        // ดึงข้อมูล Project พร้อมชื่อ User (เจ้าของ) เพื่อลดการ Query
        $projects = Project::with('user')->get();
        
        return view('projects.index', compact('projects'));
    }

    /**
     * หน้าแสดงรายละเอียด: แสดงข้อมูลโครงงานและรายการอุปกรณ์
     */
    public function show($id)
    {
        // ดึง Project ที่ระบุ พร้อมรายการ equipments ทั้งหมดที่เชื่อมโยงอยู่
        $project = Project::with(['user', 'equipments'])->findOrFail($id);
        
        // คำนวณราคารวมของอุปกรณ์ทั้งหมดในโปรเจกต์นี้
        $totalBudget = $project->equipments->sum(function($item) {
            return $item->amount * $item->unit_price;
        });

        return view('projects.show', compact('project', 'totalBudget'));
    }
}