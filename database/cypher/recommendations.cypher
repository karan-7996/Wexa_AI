// ============================================================
// Recommendation queries (used by GraphController)
// These are the graph-specific queries that show why traversal
// beats joining tables in a relational database.
// ============================================================

// ------------------------------------------------------------
// MAIN FEATURE - Multi-hop traversal:
// Find employees who have the skills a project requires.
//
// Traverses two hops in ONE query:
//   (Employee)-[:HAS_SKILL]->(Skill)<-[:REQUIRES_SKILL]-(Project)
//
// In SQL this needs Employees, Skills, Projects, employee_skill
// and project_skill join tables with multiple JOINs; here it is
// a single natural traversal.
// Parameterized: $projectId
// ------------------------------------------------------------
MATCH (p:Project {id: $projectId})
MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
RETURN e, d, collect(s) AS matchingSkills
ORDER BY size(matchingSkills) DESC, e.name;

// ------------------------------------------------------------
// Alternative form returning employees + their matching skills
// as a collected list per employee (same traversal).
// Parameterized: $projectId
// ------------------------------------------------------------
MATCH (p:Project {id: $projectId})
MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
RETURN e, collect(s) AS matchingSkills;

// ------------------------------------------------------------
// Which projects need a particular skill? (parameterized: $skillId)
// ------------------------------------------------------------
MATCH (p:Project)-[:REQUIRES_SKILL]->(s:Skill {id: $skillId})
RETURN p, s
ORDER BY p.name;

// ------------------------------------------------------------
// Colleagues connected through shared skills (2 hops via Skill):
// who could Karan talk to about Laravel?
// Parameterized: $employeeId
// ------------------------------------------------------------
MATCH (me:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)<-[:HAS_SKILL]-(other:Employee)
WHERE me <> other
RETURN other.name AS colleague, collect(s.name) AS sharedSkills
ORDER BY size(sharedSkills) DESC;

// ------------------------------------------------------------
// Dashboard overview: count nodes per label
// ------------------------------------------------------------
MATCH (n)
RETURN labels(n)[0] AS label, count(n) AS total
ORDER BY label;

// ------------------------------------------------------------
// Dashboard overview: relationship type summary
// ------------------------------------------------------------
MATCH (a)-[r]->(b)
RETURN type(r) AS relationship,
       labels(a)[0] AS fromLabel, a.name AS fromName,
       labels(b)[0] AS toLabel, b.name AS toName,
       count(r) AS total
ORDER BY total DESC;
