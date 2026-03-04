import * as go from "gojs";

(function () {
    const goLib = typeof window !== "undefined" && window.go ? window.go : null;
    if (!goLib) {
        console.error(
            "GoJS not found. Include the go.js CDN before this script, or import gojs via npm."
        );
        return;
    }
    const go = goLib;

    window.genDiagram = null;

    function initDiagram(onNodeClick) {
        const $ = go.GraphObject.make;
        go.Diagram.licenseKey = go.Diagram.licenseKey || "";

        const diagram = $(go.Diagram, "genogramDiagram", {
            initialDocumentSpot: go.Spot.Bottom,
            initialViewportSpot: go.Spot.Bottom,
            "undoManager.isEnabled": true,
            initialAutoScale: go.Diagram.Uniform,
            "clickCreatingTool.archetypeNodeData": {
                text: "new node",
                color: "lightblue",
            },
            model: $(go.GraphLinksModel, { linkKeyProperty: "key" }),
            nodeSelectionAdornmentTemplate: $(
                go.Adornment,
                "Auto",
                { layerName: "Grid" },
                $(go.Shape, "Circle", { fill: "#c1cee3", stroke: null }),
                $(go.Placeholder, { margin: 2 })
            ),
            layout: $(GenogramLayout, {
                direction: 90,
                layerSpacing: 30,
                columnSpacing: 10,
            }),
        });

        function attrFill(a) {
            switch (a) {
                case "A":
                    return "#e69aaf";
                case "B":
                    return "#f27935";
                case "C":
                    return "#d4071c";
                case "D":
                    return "#9270c2";
                case "E":
                    return "#fcf384";
                case "F":
                    return "#89c3eb";
                case "G":
                    return "#91a4c2";
                case "H":
                    return "#866310";
                case "I":
                    return "#70bdc2";
                case "J":
                    return "#a3cf62";
                case "K":
                    return "#08488f";
                case "L":
                    return "#00af54";
                case "S":
                    return "#000000";
                case "M":
                    return "#d4071c";
                default:
                    return "transparent";
            }
        }

        const tlsq = go.Geometry.parse("F M1 1 l19 0 0 19 -19 0z");
        const trsq = go.Geometry.parse("F M20 1 l19 0 0 19 -19 0z");
        const brsq = go.Geometry.parse("F M20 20 l19 0 0 19 -19 0z");
        const blsq = go.Geometry.parse("F M1 20 l19 0 0 19 -19 0z");
        const slash = go.Geometry.parse(
            "F M38 0 L40 0 40 2 2 40 0 40 0 38zF M40 38 L40 40 38 40 0 2 0 0 2 0z"
        );
        const plus = go.Geometry.parse(
            "F M18 2 L20 0 22 2 22 38 20 40 18 38zF M2 22 L0 20 2 18 38 18 40 20 38 22z"
        );

        function maleGeometry(a) {
            switch (a) {
                case "A":
                case "B":
                case "C":
                    return tlsq;
                case "D":
                case "E":
                case "F":
                    return trsq;
                case "G":
                case "H":
                case "I":
                    return brsq;
                case "J":
                case "K":
                case "L":
                    return blsq;
                case "S":
                    return slash;
                case "M":
                    return plus;
                default:
                    return tlsq;
            }
        }

        const tlarc = go.Geometry.parse("F M20 20 B 180 90 20 20 19 19 z");
        const trarc = go.Geometry.parse("F M20 20 B 270 90 20 20 19 19 z");
        const brarc = go.Geometry.parse("F M20 20 B 0 90 20 20 19 19 z");
        const blarc = go.Geometry.parse("F M20 20 B 90 90 20 20 19 19 z");

        function femaleGeometry(a) {
            switch (a) {
                case "A":
                case "B":
                case "C":
                    return tlarc;
                case "D":
                case "E":
                case "F":
                    return trarc;
                case "G":
                case "H":
                case "I":
                    return brarc;
                case "J":
                case "K":
                case "L":
                    return blarc;
                case "S":
                    return slash;
                case "M":
                    return plus;
                default:
                    return tlarc;
            }
        }

        // node templates (sama dengan versi React)
        diagram.nodeTemplateMap.add(
            "M",
            $(
                go.Node,
                "Vertical",
                {
                    locationSpot: go.Spot.Center,
                    locationObjectName: "ICON",
                    selectionObjectName: "ICON",
                },
                { click: (e, node) => onNodeClick && onNodeClick(node.data) },
                $(
                    go.Panel,
                    { name: "ICON" },
                    $(go.Shape, "Square", {
                        width: 40,
                        height: 40,
                        strokeWidth: 2,
                        fill: "white",
                        stroke: "#919191",
                        portId: "",
                    }),
                    $(
                        go.Panel,
                        {
                            itemTemplate: $(
                                go.Panel,
                                $(
                                    go.Shape,
                                    { stroke: null, strokeWidth: 0 },
                                    new go.Binding("fill", "", attrFill),
                                    new go.Binding("geometry", "", maleGeometry)
                                )
                            ),
                            margin: 1,
                        },
                        new go.Binding("itemArray", "a")
                    )
                ),
                $(
                    go.TextBlock,
                    {
                        textAlign: "center",
                        maxSize: new go.Size(80, NaN),
                        editable: true,
                    },
                    new go.Binding("text", "n")
                )
            )
        );

        diagram.nodeTemplateMap.add(
            "F",
            $(
                go.Node,
                "Vertical",
                {
                    locationSpot: go.Spot.Center,
                    locationObjectName: "ICON",
                    selectionObjectName: "ICON",
                },
                { click: (e, node) => onNodeClick && onNodeClick(node.data) },
                $(
                    go.Panel,
                    { name: "ICON" },
                    $(go.Shape, "Circle", {
                        width: 40,
                        height: 40,
                        strokeWidth: 2,
                        fill: "white",
                        stroke: "#a1a1a1",
                        portId: "",
                    }),
                    $(
                        go.Panel,
                        {
                            itemTemplate: $(
                                go.Panel,
                                $(
                                    go.Shape,
                                    { stroke: null, strokeWidth: 0 },
                                    new go.Binding("fill", "", attrFill),
                                    new go.Binding(
                                        "geometry",
                                        "",
                                        femaleGeometry
                                    )
                                )
                            ),
                            margin: 1,
                        },
                        new go.Binding("itemArray", "a")
                    )
                ),
                $(
                    go.TextBlock,
                    {
                        textAlign: "center",
                        maxSize: new go.Size(80, NaN),
                        editable: true,
                    },
                    new go.Binding("text", "n")
                )
            )
        );

        diagram.nodeTemplateMap.add(
            "N",
            $(
                go.Node,
                "Vertical",
                {
                    locationSpot: go.Spot.Center,
                    locationObjectName: "ICON",
                    selectionObjectName: "ICON",
                },
                { click: (e, node) => onNodeClick && onNodeClick(node.data) },
                $(
                    go.Panel,
                    { name: "ICON" },
                    $(go.Shape, "Triangle", {
                        width: 40,
                        height: 40,
                        strokeWidth: 2,
                        fill: "white",
                        stroke: "#a1a1a1",
                        portId: "",
                    }),
                    $(
                        go.Panel,
                        {
                            itemTemplate: $(
                                go.Panel,
                                $(
                                    go.Shape,
                                    { stroke: null, strokeWidth: 0 },
                                    new go.Binding("fill", "", attrFill),
                                    new go.Binding(
                                        "geometry",
                                        "",
                                        femaleGeometry
                                    )
                                )
                            ),
                            margin: 1,
                        },
                        new go.Binding("itemArray", "a")
                    )
                ),
                $(
                    go.TextBlock,
                    {
                        textAlign: "center",
                        maxSize: new go.Size(80, NaN),
                        editable: true,
                    },
                    new go.Binding("text", "n")
                )
            )
        );

        diagram.nodeTemplateMap.add(
            "LinkLabel",
            $(go.Node, {
                selectable: false,
                width: 1,
                height: 1,
                fromEndSegmentLength: 20,
            })
        );

        diagram.linkTemplate = $(
            go.Link,
            new go.Binding("routing", "routing"),
            {
                corner: 5,
                layerName: "Background",
                selectable: false,
                fromSpot: go.Spot.Bottom,
                toSpot: go.Spot.Top,
            },
            $(go.Shape, { stroke: "#424242", strokeWidth: 2 })
        );

        diagram.linkTemplateMap.add(
            "Marriage",
            $(
                go.Link,
                { selectable: false },
                $(go.Shape, { strokeWidth: 2.5, stroke: "#5d8cc1" })
            )
        );

        diagram.nodeTemplate = $(
            go.Node,
            "Auto",
            new go.Binding("location", "loc", go.Point.parse).makeTwoWay(
                go.Point.stringify
            ),
            $(
                go.Shape,
                "Rectangle",
                { name: "SHAPE", fill: "white", strokeWidth: 0 },
                new go.Binding("fill", "color")
            ),
            $(
                go.TextBlock,
                { margin: 8, editable: true },
                new go.Binding("text").makeTwoWay()
            )
        );

        return diagram;
    }

    // ---------- helper functions from original ----------
    function setupDiagram(diagram, array, focusId) {
        diagram.model = go.GraphObject.make(go.GraphLinksModel, {
            linkLabelKeysProperty: "labelKeys",
            nodeCategoryProperty: "s",
            copiesArrays: true,
            nodeDataArray: array,
            linkKeyProperty: "key",
        });
        setupMarriages(diagram);
        setupParents(diagram);

        var node = diagram.findNodeForKey(focusId);
        if (node !== null) diagram.select(node);
    }

    function findMarriage(diagram, a, b) {
        var nodeA = diagram.findNodeForKey(a);
        var nodeB = diagram.findNodeForKey(b);
        if (nodeA !== null && nodeB !== null) {
            var it = nodeA.findLinksBetween(nodeB);
            while (it.next()) {
                var link = it.value;
                if (link.data !== null && link.data.category === "Marriage")
                    return link;
            }
        }
        return null;
    }

    function setupMarriages(diagram) {
        var model = diagram.model;
        var nodeDataArray = model.nodeDataArray;
        for (var i = 0; i < nodeDataArray.length; i++) {
            var data = nodeDataArray[i];
            var key = data.key;
            var uxs = data.ux;
            if (uxs !== undefined) {
                if (typeof uxs === "number") uxs = [uxs];
                for (var j = 0; j < uxs.length; j++) {
                    var wife = uxs[j];
                    if (key === wife) continue;
                    var link = findMarriage(diagram, key, wife);
                    if (link === null) {
                        var mlab = { s: "LinkLabel" };
                        model.addNodeData(mlab);
                        var mdata = {
                            from: key,
                            to: wife,
                            labelKeys: [mlab.key],
                            category: "Marriage",
                        };
                        model.addLinkData(mdata);
                    }
                }
            }
            var virs = data.vir;
            if (virs !== undefined) {
                if (typeof virs === "number") virs = [virs];
                for (var j = 0; j < virs.length; j++) {
                    var husband = virs[j];
                    if (key === husband) continue;
                    var link = findMarriage(diagram, key, husband);
                    if (link === null) {
                        var mlab = { s: "LinkLabel" };
                        model.addNodeData(mlab);
                        var mdata = {
                            from: key,
                            to: husband,
                            labelKeys: [mlab.key],
                            category: "Marriage",
                        };
                        model.addLinkData(mdata);
                    }
                }
            }
        }
    }

    function setupParents(diagram) {
        var model = diagram.model;
        var nodeDataArray = model.nodeDataArray;
        for (var i = 0; i < nodeDataArray.length; i++) {
            var data = nodeDataArray[i];
            var key = data.key;
            var mother = data.m;
            var father = data.f;
            var twin = data.t;
            if (mother !== undefined && father !== undefined) {
                var link = findMarriage(diagram, mother, father);
                if (link === null) {
                    if (window.console)
                        window.console.log(
                            "unknown marriage: " + mother + " & " + father
                        );
                    continue;
                }
                var mdata = link.data;
                var mlabkey = mdata.labelKeys[0];
                var cdata;
                if (twin !== undefined) {
                    cdata = { from: mlabkey, to: key, routing: go.Link.Normal };
                } else {
                    cdata = {
                        from: mlabkey,
                        to: key,
                        routing: go.Link.Orthogonal,
                    };
                }
                diagram.model.addLinkData(cdata);
            }
        }
    }

    // ---------- New style class-based layout (menggantikan Diagram.inherit) ----------
    class GenogramLayout extends go.LayeredDigraphLayout {
        constructor() {
            super();
            this.initializeOption = go.LayeredDigraphLayout.InitDepthFirstIn;
            this.spouseSpacing = 30;
        }

        makeNetwork(coll) {
            const net = this.createNetwork();
            if (coll instanceof go.Diagram) {
                this.add(net, coll.nodes, true);
                this.add(net, coll.links, true);
            } else if (coll instanceof go.Group) {
                this.add(net, coll.memberParts, false);
            } else if (coll.iterator) {
                this.add(net, coll.iterator, false);
            }
            return net;
        }

        add(net, coll, nonmemberonly) {
            var multiSpousePeople = new go.Set();
            var it = coll.iterator;
            while (it.next()) {
                var node = it.value;
                if (!(node instanceof go.Node)) continue;
                if (!node.isLayoutPositioned || !node.isVisible()) continue;
                if (nonmemberonly && node.containingGroup !== null) continue;
                if (node.isLinkLabel) {
                    var link = node.labeledLink;
                    var spouseA = link.fromNode;
                    var spouseB = link.toNode;
                    var vertex = net.addNode(node);
                    vertex.width =
                        spouseA.actualBounds.width +
                        this.spouseSpacing +
                        spouseB.actualBounds.width;
                    vertex.height = Math.max(
                        spouseA.actualBounds.height,
                        spouseB.actualBounds.height
                    );
                    vertex.focus = new go.Point(
                        spouseA.actualBounds.width + this.spouseSpacing / 2,
                        vertex.height / 2
                    );
                } else {
                    var marriages = 0;
                    node.linksConnected.each(function (l) {
                        if (l.isLabeledLink) marriages++;
                    });
                    if (marriages === 0) {
                        net.addNode(node);
                    } else if (marriages > 1) {
                        multiSpousePeople.add(node);
                    }
                }
            }

            it.reset();
            while (it.next()) {
                var link = it.value;
                if (!(link instanceof go.Link)) continue;
                if (!link.isLayoutPositioned || !link.isVisible()) continue;
                if (nonmemberonly && link.containingGroup !== null) continue;
                if (!link.isLabeledLink) {
                    var parent = net.findVertex(link.fromNode);
                    var child = net.findVertex(link.toNode);
                    if (child !== null) {
                        net.linkVertexes(parent, child, link);
                    } else {
                        link.toNode.linksConnected.each(function (l) {
                            if (!l.isLabeledLink) return;
                            var mlab = l.labelNodes.first();
                            var mlabvert = net.findVertex(mlab);
                            if (mlabvert !== null) {
                                net.linkVertexes(parent, mlabvert, link);
                            }
                        });
                    }
                }
            }

            while (multiSpousePeople.count > 0) {
                var node = multiSpousePeople.first();
                var cohort = new go.Set();
                this.extendCohort(cohort, node);
                var dummyvert = net.createVertex();
                net.addVertex(dummyvert);
                var marriages = new go.Set();
                cohort.each(function (n) {
                    n.linksConnected.each(function (l) {
                        marriages.add(l);
                    });
                });
                marriages.each(function (link) {
                    var mlab = link.labelNodes.first();
                    var v = net.findVertex(mlab);
                    if (v !== null) {
                        net.linkVertexes(dummyvert, v, null);
                    }
                });
                multiSpousePeople.removeAll(cohort);
            }
        }

        extendCohort(coll, node) {
            if (coll.has(node)) return;
            coll.add(node);
            var lay = this;
            node.linksConnected.each(function (l) {
                if (l.isLabeledLink) {
                    lay.extendCohort(coll, l.fromNode);
                    lay.extendCohort(coll, l.toNode);
                }
            });
        }

        assignLayers() {
            go.LayeredDigraphLayout.prototype.assignLayers.call(this);
            var horiz = this.direction === 0.0 || this.direction === 180.0;
            var maxsizes = [];
            this.network.vertexes.each(function (v) {
                var lay = v.layer;
                var max = maxsizes[lay];
                if (max === undefined) max = 0;
                var sz = horiz ? v.width : v.height;
                if (sz > max) maxsizes[lay] = sz;
            });
            this.network.vertexes.each(function (v) {
                var lay = v.layer;
                var max = maxsizes[lay];
                if (horiz) {
                    v.focus = new go.Point(0, v.height / 2);
                    v.width = max;
                } else {
                    v.focus = new go.Point(v.width / 2, 0);
                    v.height = max;
                }
            });
        }

        commitNodes() {
            go.LayeredDigraphLayout.prototype.commitNodes.call(this);
            this.network.vertexes.each(function (v) {
                if (v.node !== null && !v.node.isLinkLabel) {
                    v.node.position = new go.Point(v.x, v.y);
                }
            });
            var layout = this;
            this.network.vertexes.each(function (v) {
                if (v.node === null) return;
                if (!v.node.isLinkLabel) return;
                var labnode = v.node;
                var lablink = labnode.labeledLink;
                lablink.invalidateRoute();
                var spouseA = lablink.fromNode;
                var spouseB = lablink.toNode;
                if (spouseA.data.s === "F") {
                    var temp = spouseA;
                    spouseA = spouseB;
                    spouseB = temp;
                }
                var aParentsNode = layout.findParentsMarriageLabelNode(spouseA);
                var bParentsNode = layout.findParentsMarriageLabelNode(spouseB);
                if (
                    aParentsNode !== null &&
                    bParentsNode !== null &&
                    aParentsNode.position.x > bParentsNode.position.x
                ) {
                    var temp = spouseA;
                    spouseA = spouseB;
                    spouseB = temp;
                }
                spouseA.position = new go.Point(v.x, v.y);
                spouseB.position = new go.Point(
                    v.x + spouseA.actualBounds.width + layout.spouseSpacing,
                    v.y
                );
                if (spouseA.opacity === 0) {
                    var pos = new go.Point(
                        v.centerX - spouseA.actualBounds.width / 2,
                        v.y
                    );
                    spouseA.position = pos;
                    spouseB.position = pos;
                } else if (spouseB.opacity === 0) {
                    var pos = new go.Point(
                        v.centerX - spouseB.actualBounds.width / 2,
                        v.y
                    );
                    spouseA.position = pos;
                    spouseB.position = pos;
                }
            });

            this.network.vertexes.each(function (v) {
                if (v.node === null || v.node.linksConnected.count > 1) return;
                var mnode = layout.findParentsMarriageLabelNode(v.node);
                if (mnode !== null && mnode.linksConnected.count === 1) {
                    var mvert = layout.network.findVertex(mnode);
                    var newbnds = v.node.actualBounds.copy();
                    newbnds.x = mvert.centerX - v.node.actualBounds.width / 2;
                    var overlaps = layout.diagram.findObjectsIn(
                        newbnds,
                        function (x) {
                            return x.part;
                        },
                        function (p) {
                            return p !== v.node;
                        },
                        true
                    );
                    if (overlaps.count === 0) {
                        v.node.move(newbnds.position);
                    }
                }
            });
        }

        findParentsMarriageLabelNode(node) {
            var it = node.findNodesInto();
            while (it.next()) {
                var n = it.value;
                if (n.isLinkLabel) return n;
            }
            return null;
        }
    } // end class GenogramLayout

    function handleModelChange(e) {
        // placeholder untuk simpan ke server jika perlu
        console.log("ModelChanged", e);
    }

    function createGenogram(dataArray, focusId, onNodeClick) {
        window.genDiagram = initDiagram(onNodeClick);
        if (Array.isArray(dataArray) && dataArray.length) {
            setupDiagram(window.genDiagram, dataArray, focusId || null);
        } else {
            window.genDiagram.model = new go.GraphLinksModel([], []);
        }
        window.genDiagram.model.addChangedListener(handleModelChange);
        return window.genDiagram;
    }

    function addPerson(newPerson) {
        const diagram = window.genDiagram;
        if (!diagram || !diagram.model) return;

        diagram.startTransaction("add person");
        diagram.model.addNodeData(newPerson);

        // 🔹 pasangan (ux / vir)
        const partnerKey = newPerson.ux || newPerson.vir;
        if (partnerKey) {
            const partner = diagram.findNodeForKey(partnerKey);
            if (partner) {
                setupMarriages(diagram);
            }
        }

        const father = diagram.findNodeForKey(newPerson.f);
        const mother = diagram.findNodeForKey(newPerson.m);

        if (father && mother) {
            let marriage = null;
            diagram.links.each((l) => {
                if (
                    l.category === "Marriage" &&
                    ((l.fromNode === father && l.toNode === mother) ||
                        (l.fromNode === mother && l.toNode === father))
                ) {
                    marriage = l.labelNodes.first();
                }
            });

            if (!marriage) {
                marriage = { key: -Math.floor(Math.random() * 10000) };
                diagram.model.addNodeData(marriage);
                diagram.model.addLinkData({
                    from: father.data.key,
                    to: mother.data.key,
                    category: "Marriage",
                    labelKeys: [marriage.key],
                });
            }

            const twin = newPerson.t;
            const cdata = {
                from: marriage.key,
                to: newPerson.key,
                category: "ParentChild", // ✅ biar pakai template orthogonal
                routing: twin ? go.Link.Normal : go.Link.Orthogonal,
            };
            diagram.model.addLinkData(cdata);
        }

        const node = diagram.findNodeForKey(newPerson.key);
        if (node) {
            diagram.select(node);
            diagram.centerRect(node.actualBounds);
        }

        diagram.commitTransaction("add person");
    }

    window.addPerson = addPerson;
    window.createGenogram = createGenogram;
    window.setupMarriages = setupMarriages;
    window.setupParents = setupParents;
})(); // end IIFE
