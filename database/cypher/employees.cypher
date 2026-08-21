// ============================================================
// Employee queries (used by EmployeeController)
// ============================================================

// 1. Get all employees with department, skills and projects
MATCH (e:Employee)
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
OPTIONAL MATCH (e)-[:HAS_SKILL]->(s:Skill)
OPTIONAL MATCH (e)-[:WORKS_ON]->(p:Project)
RETURN e, d,
       collect(DISTINCT s) AS skills,
       collect(DISTINCT p) AS projects
ORDER BY e.name;

// 2. Get one employee with everything connected (parameterized: $id)
MATCH (e:Employee {id: $id})
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
OPTIONAL MATCH (e)-[:HAS_SKILL]->(s:Skill)
OPTIONAL MATCH (e)-[:WORKS_ON]->(p:Project)
RETURN e, d,
       collect(DISTINCT s) AS skills,
       collect(DISTINCT p) AS projects;
