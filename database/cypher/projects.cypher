// ============================================================
// Project queries (used by ProjectController)
// ============================================================

// 1. Get all projects with required skills and team size
MATCH (p:Project)
OPTIONAL MATCH (p)-[:REQUIRES_SKILL]->(s:Skill)
OPTIONAL MATCH (member:Employee)-[:WORKS_ON]->(p)
RETURN p,
       collect(DISTINCT s) AS requiredSkills,
       count(DISTINCT member) AS teamSize
ORDER BY p.name;

// 2. Get one project with its required skills (parameterized: $id)
MATCH (p:Project {id: $id})
OPTIONAL MATCH (p)-[:REQUIRES_SKILL]->(s:Skill)
RETURN p, collect(DISTINCT s) AS requiredSkills;

// 3. Find employees working on a project (parameterized: $id)
MATCH (e:Employee)-[:WORKS_ON]->(p:Project {id: $id})
RETURN e
ORDER BY e.name;
