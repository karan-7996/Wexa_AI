// ============================================================
// Skill queries (used by SkillController)
// ============================================================

// 1. Get all skills with usage counts
MATCH (s:Skill)
OPTIONAL MATCH (e:Employee)-[:HAS_SKILL]->(s)
OPTIONAL MATCH (p:Project)-[:REQUIRES_SKILL]->(s)
RETURN s.name AS name, s.id AS id,
       count(DISTINCT e) AS employeeCount,
       count(DISTINCT p) AS projectCount
ORDER BY name;

// 2. Get one skill with connected employees and projects (parameterized: $id)
MATCH (s:Skill {id: $id})
OPTIONAL MATCH (e:Employee)-[:HAS_SKILL]->(s)
OPTIONAL MATCH (p:Project)-[:REQUIRES_SKILL]->(s)
RETURN s,
       collect(DISTINCT e) AS employees,
       collect(DISTINCT p) AS projects;

// 3. Get employee skills only (parameterized: $employeeId)
MATCH (e:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)
RETURN s
ORDER BY s.name;

// 4. Get project required skills only (parameterized: $projectId)
MATCH (p:Project {id: $projectId})-[:REQUIRES_SKILL]->(s:Skill)
RETURN s
ORDER BY s.name;
